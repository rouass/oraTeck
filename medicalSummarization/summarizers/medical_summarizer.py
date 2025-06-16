from transformers import pipeline
import re
from typing import List, Dict, Optional
import asyncio
import os

class MedicalSummarizer:
    
    def __init__(self):
        self.summarizer = None
        self.models_loaded = False
        self.model_name = "sshleifer/distilbart-cnn-6-6"
        
    async def load_models(self):
        if self.models_loaded:
            return
            
        try:
            self.summarizer = pipeline(
                "summarization", 
                model=self.model_name,
                device=-1,
                framework="pt",
                model_kwargs={"low_cpu_mem_usage": True}
            )
            
            self.models_loaded = True
            
        except Exception as e:
            self.summarizer = None
            self.models_loaded = True

    async def generate_summary(self, text: str, max_length: int = 150) -> str:
        try:
            if not self.models_loaded:
                await self.load_models()
            
            if not text or len(text.strip()) < 10:
                return "Text too short for summarization"
            
            if not self.summarizer:
                return self._rule_based_summary(text, max_length)
            
            cleaned_text = self._minimal_preprocess(text)
            
            summary_result = self.summarizer(
                cleaned_text,
                max_length=min(max_length, 100),
                min_length=20,
                do_sample=False,
                truncation=True,
                num_beams=1,
                early_stopping=True
            )
            
            return self._clean_summary(summary_result[0]['summary_text'])
            
        except Exception as e:
            return self._rule_based_summary(text, max_length)

            

    def _minimal_preprocess(self, text: str) -> str:
        text = re.sub(r'\s+', ' ', text).strip()
        
        patterns = [
            r'(?i)(diagnosis|impression|conclusion)[\s:]*([^.]*\.)',
            r'(?i)(findings|results)[\s:]*([^.]*\.)',
            r'(?i)(recommendation|treatment)[\s:]*([^.]*\.)'
        ]
        
        key_info = []
        for pattern in patterns:
            match = re.search(pattern, text)
            if match:
                key_info.append(match.group(0))
        
        if key_info:
            priority_text = ' '.join(key_info) + ' ' + text[:1000]
            return priority_text[:1500]
        
        return text[:1500]

    def _rule_based_summary(self, text: str, max_length: int) -> str:
        sentences = re.split(r'[.!?]+', text)
        
        medical_terms = [
            'diagnosis', 'findings', 'impression', 'conclusion', 'results',
            'treatment', 'medication', 'symptoms', 'examination', 'condition',
            'normal', 'abnormal', 'patient', 'doctor', 'recommendation'
        ]
        
        scored_sentences = []
        for sentence in sentences:
            sentence = sentence.strip()
            if len(sentence) > 15:
                score = sum(1 for term in medical_terms 
                          if term.lower() in sentence.lower())
                if re.search(r'\d+', sentence):
                    score += 1
                scored_sentences.append((score, sentence))
        
        scored_sentences.sort(reverse=True, key=lambda x: x[0])
        
        summary_sentences = []
        word_count = 0
        target_words = min(max_length, 100)
        
        for score, sentence in scored_sentences:
            sentence_words = len(sentence.split())
            if word_count + sentence_words <= target_words and len(summary_sentences) < 5:
                summary_sentences.append(sentence)
                word_count += sentence_words
            if word_count >= target_words:
                break
        
        if not summary_sentences:
            summary_sentences = [s.strip() for s in sentences[:3] if len(s.strip()) > 15]
        
        summary = '. '.join(summary_sentences)
        return self._clean_summary(summary)

    def _clean_summary(self, summary: str) -> str:
        summary = re.sub(r'\s+', ' ', summary).strip()
        
        if summary and not summary[-1] in '.!?':
            summary += '.'
        
        if summary:
            summary = summary[0].upper() + summary[1:]
        
        return summary

    def extract_medical_entities(self, text: str) -> Dict[str, List[str]]:
        entities = {
            'medications': [],
            'conditions': [],
            'procedures': [],
            'measurements': []
        }
        
        patterns = {
            'medications': [
                r'\b\w*(?:cillin|mycin|prazole|statin|olol)\b',
                r'(?i)\b(?:aspirin|ibuprofen|morphine|insulin)\b'
            ],
            'conditions': [
                r'(?i)\b(?:diabetes|hypertension|pneumonia|fracture|cancer)\b',
                r'(?i)\b(?:infection|inflammation|pain|fever)\b'
            ],
            'procedures': [
                r'(?i)\b(?:surgery|x-ray|mri|ct|scan|biopsy)\b',
                r'(?i)\b(?:examination|test|procedure)\b'
            ],
            'measurements': [
                r'(\d+\.?\d*)\s*(mg|ml|mm|cm|kg|°C|°F|mmHg)',
                r'\b\d+\.?\d*\s*(?:years old|mg|ml)\b'
            ]
        }
        
        for category, pattern_list in patterns.items():
            found = set()
            for pattern in pattern_list:
                matches = re.findall(pattern, text, re.IGNORECASE)
                for match in matches:
                    if isinstance(match, tuple):
                        item = ' '.join(match).strip()
                    else:
                        item = match.strip()
                    if len(item) > 2:
                        found.add(item.lower())
            entities[category] = list(found)[:5]
        
        return entities

    async def generate_comprehensive_medical_summary(self, text: str, max_length: int = 200) -> str:
        return await self.generate_summary(text, max_length)

    def extract_key_medical_insights(self, text: str) -> Dict[str, List[str]]:
        insights = {
            'key_findings': [],
            'diagnoses': [],
            'recommendations': []
        }
        
        patterns = {
            'key_findings': r'(?i)(findings?|results?)[:\s]*([^.]*)',
            'diagnoses': r'(?i)(diagnosis|impression)[:\s]*([^.]*)',
            'recommendations': r'(?i)(recommend|plan)[:\s]*([^.]*)'
        }
        
        for category, pattern in patterns.items():
            matches = re.findall(pattern, text, re.IGNORECASE)
            items = []
            for match in matches:
                if isinstance(match, tuple) and len(match) > 1:
                    item = match[1].strip()
                    if len(item) > 10:
                        items.append(item)
            insights[category] = items[:3]
        
        return insights