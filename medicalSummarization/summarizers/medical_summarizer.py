from transformers import pipeline
import re
from typing import List, Dict, Optional
import asyncio
from collections import Counter
import nltk
from nltk.tokenize import sent_tokenize
from nltk.corpus import stopwords

class EnhancedMedicalSummarizer:
    
    def __init__(self):
        self.summarizer = None
        self.stop_words = set(stopwords.words('english'))
        
    async def load_models(self):
        self.summarizer = pipeline(
            "summarization", 
            model="facebook/bart-large-cnn",
            device=-1,
            max_length=512,
            truncation=True
        )

    async def generate_summary(self, text: str, max_length: int = 150) -> str:
        try:
            if not self.summarizer:
                await self.load_models()
            
            processed_text = self._preprocess(text)
            
            if self._is_text_already_summarized(processed_text, max_length):
                return self._create_intelligent_summary(processed_text, max_length)
            
            summary_result = self.summarizer(
                processed_text,
                max_length=max_length,
                min_length=max(30, max_length // 3),
                do_sample=False,
                truncation=True,
                clean_up_tokenization_spaces=True
            )
            
            raw_summary = summary_result[0]['summary_text']
            final_summary = self._postprocess(raw_summary, processed_text)
            
            if self._is_repetitive_summary(final_summary):
                return self._create_extractive_summary(processed_text, max_length)
            
            return final_summary
            
        except Exception as e:
            return self._create_extractive_summary(text, max_length)

    def _preprocess(self, text: str) -> str:
        text = re.sub(r'\s+', ' ', text).strip()
        
        medical_preservations = [
            (r'(\d+\.?\d*)\s*(mm|ml|cc|cm|kg|°C|°F|Tesla|T)\b', r'\1\2'),
            (r'\b(MRI|CT|X-ray|EKG|ECG|BP|HR|RR|Th\d+|L\d+|C\d+)\b', r'\1'),
            (r'\b(Dr|Mr|Mrs|Ms)\.\s+', r'\1. '),
            (r'\b(cerebellar|occipital|foramen|tonsils|kyphosis|degenerative)\b', r'\1')
        ]
        
        for pattern, replacement in medical_preservations:
            text = re.sub(pattern, replacement, text, flags=re.IGNORECASE)
        
        text = self._deduplicate_sentences(text)
        return text[:1500]

    def _deduplicate_sentences(self, text: str) -> str:
        sentences = sent_tokenize(text)
        unique_sentences = []
        seen_content = set()
        
        for sentence in sentences:
            normalized = re.sub(r'[^\w\s]', '', sentence.lower())
            normalized = ' '.join(normalized.split())
            
            is_duplicate = False
            for seen in seen_content:
                if self._sentence_similarity(normalized, seen) > 0.8:
                    is_duplicate = True
                    break
            
            if not is_duplicate and len(sentence.strip()) > 15:
                unique_sentences.append(sentence)
                seen_content.add(normalized)
        
        return ' '.join(unique_sentences)

    def _sentence_similarity(self, sent1: str, sent2: str) -> float:
        words1 = set(sent1.lower().split())
        words2 = set(sent2.lower().split())
        
        if not words1 or not words2:
            return 0.0
        
        intersection = words1.intersection(words2)
        union = words1.union(words2)
        
        return len(intersection) / len(union) if union else 0.0

    def _is_text_already_summarized(self, text: str, target_length: int) -> bool:
        word_count = len(text.split())
        sentence_count = len(sent_tokenize(text))
        return word_count <= target_length * 1.5 and sentence_count <= 3

    def _is_repetitive_summary(self, summary: str) -> bool:
        sentences = sent_tokenize(summary)
        if len(sentences) < 2:
            return False
        
        sentence_set = set()
        for sentence in sentences:
            normalized = re.sub(r'[^\w\s]', '', sentence.lower())
            if normalized in sentence_set:
                return True
            sentence_set.add(normalized)
        
        for i, sent1 in enumerate(sentences):
            for sent2 in sentences[i+1:]:
                if self._sentence_similarity(sent1, sent2) > 0.7:
                    return True
        
        return False

    def _postprocess(self, summary: str, original_text: str) -> str:
        summary = re.sub(r'\s+', ' ', summary).strip()
        
        medical_fixes = [
            (r'\bmri\b', 'MRI'),
            (r'\bct\b', 'CT'),
            (r'\bth(\d+)\b', r'Th\1'),
            (r'\bl(\d+)\b', r'L\1'),
            (r'\bc(\d+)\b', r'C\1'),
            (r'\bmm\b', 'mm'),
            (r'\bcm\b', 'cm'),
            (r'\bmg\b', 'mg'),
            (r'\bml\b', 'ml')
        ]
        
        for pattern, replacement in medical_fixes:
            summary = re.sub(pattern, replacement, summary, flags=re.IGNORECASE)
        
        sentences = [s.strip() for s in summary.split('.') if s.strip()]
        clean_sentences = []
        
        for sentence in sentences:
            if len(sentence) > 10:
                sentence = sentence[0].upper() + sentence[1:] if sentence else ""
                clean_sentences.append(sentence)
        
        result = '. '.join(clean_sentences)
        if result and not result.endswith('.'):
            result += '.'
            
        return result

    def _create_extractive_summary(self, text: str, max_length: int) -> str:
        sentences = sent_tokenize(text)
        
        if len(sentences) <= 2:
            return text.strip()
        
        scored_sentences = []
        
        medical_keywords = {
            'cerebellar': 3, 'tonsils': 3, 'occipital': 3, 'foramen': 3,
            'kyphosis': 2, 'degenerative': 2, 'changes': 2, 'dehydration': 2,
            'MRI': 2, 'CT': 2, 'findings': 2, 'examination': 2,
            'normal': 1, 'abnormal': 1, 'preserved': 1, 'observed': 1,
            'patient': 1, 'study': 1, 'results': 1, 'level': 1
        }
        
        for i, sentence in enumerate(sentences):
            if len(sentence.strip()) < 15:
                continue
                
            score = 0
            sentence_lower = sentence.lower()
            
            for keyword, weight in medical_keywords.items():
                if keyword.lower() in sentence_lower:
                    score += weight
            
            if i == 0:
                score += 2
            elif i == len(sentences) - 1:
                score += 1
            
            word_count = len(sentence.split())
            if word_count > 25:
                score -= 1
            
            scored_sentences.append((score, i, sentence.strip()))
        
        scored_sentences.sort(reverse=True, key=lambda x: x[0])
        
        selected_sentences = []
        word_count = 0
        used_indices = set()
        
        for score, idx, sentence in scored_sentences:
            sentence_words = len(sentence.split())
            
            is_similar = False
            for selected in selected_sentences:
                if self._sentence_similarity(sentence, selected) > 0.6:
                    is_similar = True
                    break
            
            if not is_similar and word_count + sentence_words <= max_length:
                selected_sentences.append(sentence)
                used_indices.add(idx)
                word_count += sentence_words
            
            if word_count >= max_length * 0.9:
                break
        
        final_sentences = []
        for i, sentence in enumerate(sentences):
            if i in used_indices:
                final_sentences.append(sentence.strip())
        
        if not final_sentences:
            final_sentences = [s.strip() for s in sentences[:2] if len(s.strip()) > 15]
        
        result = '. '.join(final_sentences)
        if not result.endswith('.'):
            result += '.'
        
        return result

    def _create_intelligent_summary(self, text: str, max_length: int) -> str:
        sentences = sent_tokenize(text)
        
        if len(sentences) <= 2:
            return self._postprocess(text, text)
        
        return self._create_extractive_summary(text, max_length)

    async def generate_comprehensive_medical_summary(self, combined_text: str, max_length: int = 300) -> str:
        try:
            sections = self._parse_document_sections(combined_text)
            consolidated_content = self._consolidate_medical_information(sections)
            
            if len(consolidated_content) > max_length * 2:
                summary = await self.generate_summary(consolidated_content, max_length)
            else:
                summary = self._create_extractive_summary(consolidated_content, max_length)
            
            return summary
            
        except Exception as e:
            return self._create_extractive_summary(combined_text, max_length)

    def _parse_document_sections(self, combined_text: str) -> Dict[str, List[str]]:
        sections = {
            'findings': [],
            'anatomy': [],
            'measurements': [],
            'equipment': [],
            'general': []
        }
        
        documents = re.split(r'\n\s*---\s*\n', combined_text)
        
        for doc in documents:
            lines = doc.split('\n')
            for line in lines:
                line = line.strip()
                if len(line) < 10:
                    continue
                
                line_lower = line.lower()
                if any(word in line_lower for word in ['findings', 'results', 'examination']):
                    sections['findings'].append(line)
                elif any(word in line_lower for word in ['cerebellar', 'tonsils', 'occipital', 'foramen']):
                    sections['anatomy'].append(line)
                elif re.search(r'\d+\.?\d*\s*(mm|cm|Tesla)', line):
                    sections['measurements'].append(line)
                elif any(word in line_lower for word in ['mri', 'ct', 'philips']):
                    sections['equipment'].append(line)
                else:
                    sections['general'].append(line)
        
        return sections

    def _consolidate_medical_information(self, sections: Dict[str, List[str]]) -> str:
        consolidated_parts = []
        
        for category, items in sections.items():
            if not items:
                continue
            
            unique_items = []
            seen = set()
            
            for item in items:
                normalized = re.sub(r'[^\w\s]', '', item.lower())
                if normalized not in seen and len(item.strip()) > 15:
                    unique_items.append(item.strip())
                    seen.add(normalized)
            
            if unique_items:
                consolidated_parts.extend(unique_items[:3])
        
        return ' '.join(consolidated_parts)

    def extract_medical_entities(self, text: str) -> Dict[str, List[str]]:
        entities = {
            'anatomy': [],
            'measurements': [],
            'equipment': [],
            'findings': [],
            'conditions': []
        }
        
        patterns = {
            'anatomy': r'(?i)\b(cerebellar|tonsils|occipital|foramen|atlanto|thoracic|kyphosis|vertebra|disc)\b',
            'measurements': r'(\d+\.?\d*)\s*(mm|cm|Tesla|T|distance|level)\b',
            'equipment': r'(?i)\b(MRI|CT|Philips|Achieva|Intera|scanner|machine)\b',
            'findings': r'(?i)\b(normal|abnormal|preserved|observed|located|unremarkable|significant)\b',
            'conditions': r'(?i)\b(degenerative|dehydration|changes|malformation|stenosis)\b'
        }
        
        for category, pattern in patterns.items():
            matches = re.findall(pattern, text)
            if matches:
                processed_matches = []
                for match in matches:
                    if isinstance(match, tuple):
                        processed_matches.append(' '.join(match))
                    else:
                        processed_matches.append(match)
                
                unique_matches = list(dict.fromkeys(processed_matches))[:5]
                entities[category] = unique_matches
        
        return entities