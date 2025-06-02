from fastapi import FastAPI, File, UploadFile, HTTPException, Form
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel
import uvicorn
import tempfile
import os
from typing import Optional
import nltk

from extractors.text_extractor import TextExtractor
from summarizers.enhanced_medical_summarizer import EnhancedMedicalSummarizer

try:
    nltk.download('punkt', quiet=True)
    nltk.download('stopwords', quiet=True)
except:
    pass

app = FastAPI(title="Medical NLP Service", version="1.0.0")

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

text_extractor = TextExtractor()
summarizer = EnhancedMedicalSummarizer()

class SummarizeRequest(BaseModel):
    text: str
    max_length: int = 150

class MedicalRecordSummarizeRequest(BaseModel):
    combined_text: str
    max_length: int = 300
    medical_record_id: int

@app.on_event("startup")
async def startup_event():
    await summarizer.load_models()

@app.get("/health")
async def health_check():
    return {
        "status": "healthy", 
        "service": "Medical NLP Service",
        "version": "1.0.0",
        "model_loaded": summarizer.summarizer is not None
    }

@app.post("/extract-text")
async def extract_text(file: UploadFile = File(...)):
    try:
        with tempfile.NamedTemporaryFile(delete=False, suffix=f".{file.filename.split('.')[-1]}") as tmp_file:
            content = await file.read()
            tmp_file.write(content)
            tmp_file_path = tmp_file.name

        extracted_text = text_extractor.extract_from_file(tmp_file_path, file.content_type)
        os.unlink(tmp_file_path)
        
        return {
            "success": True,
            "text": extracted_text,
            "word_count": len(extracted_text.split()),
            "char_count": len(extracted_text)
        }
        
    except Exception as e:
        raise HTTPException(status_code=500, detail=f"Text extraction failed: {str(e)}")

@app.post("/summarize")
async def summarize_text(request: SummarizeRequest):
    try:
        if not request.text or len(request.text.strip()) < 10:
            raise HTTPException(status_code=400, detail="Text is required and must be at least 10 characters long")
        
        summary = await summarizer.generate_summary(request.text, request.max_length)
        
        if not summary or len(summary.strip()) < 5:
            summary = summarizer._create_extractive_summary(request.text, request.max_length)
        
        return {
            "success": True,
            "summary": summary,
            "original_length": len(request.text.split()),
            "summary_length": len(summary.split())
        }
        
    except Exception as e:
        raise HTTPException(status_code=500, detail=f"Summarization failed: {str(e)}")

@app.post("/summarize-medical-record")
async def summarize_medical_record(request: MedicalRecordSummarizeRequest):
    try:
        if not request.combined_text or len(request.combined_text.strip()) < 20:
            raise HTTPException(status_code=400, detail="Combined text is required and must be meaningful")
        
        if summarizer._is_repetitive_summary(request.combined_text):
            comprehensive_summary = summarizer._create_extractive_summary(
                request.combined_text, 
                request.max_length
            )
        else:
            comprehensive_summary = await summarizer.generate_comprehensive_medical_summary(
                request.combined_text, 
                request.max_length
            )
        
        if summarizer._is_repetitive_summary(comprehensive_summary):
            comprehensive_summary = summarizer._create_extractive_summary(
                request.combined_text, 
                request.max_length
            )
        
        medical_entities = summarizer.extract_medical_entities(request.combined_text)
        
        return {
            "success": True,
            "comprehensive_summary": comprehensive_summary,
            "medical_entities": medical_entities,
            "original_length": len(request.combined_text.split()),
            "summary_length": len(comprehensive_summary.split()),
            "medical_record_id": request.medical_record_id
        }
        
    except Exception as e:
        raise HTTPException(status_code=500, detail=f"Medical record summarization failed: {str(e)}")

@app.post("/process-document")
async def process_document(
    file: UploadFile = File(...),
    medical_record_id: int = Form(...),
    document_type: str = Form(...),
    max_summary_length: int = Form(150)
):
    try:
        with tempfile.NamedTemporaryFile(delete=False, suffix=f".{file.filename.split('.')[-1]}") as tmp_file:
            content = await file.read()
            tmp_file.write(content)
            tmp_file_path = tmp_file.name

        extracted_text = text_extractor.extract_from_file(tmp_file_path, file.content_type)
        
        if not extracted_text or len(extracted_text.strip()) < 10:
            os.unlink(tmp_file_path)
            raise HTTPException(status_code=400, detail="Could not extract meaningful text from document")
        
        summary = await summarizer.generate_summary(extracted_text, max_summary_length)
        
        if not summary or len(summary.strip()) < 10:
            summary = summarizer._create_extractive_summary(extracted_text, max_summary_length)
        
        entities = summarizer.extract_medical_entities(extracted_text)
        os.unlink(tmp_file_path)
        
        return {
            "success": True,
            "extracted_text": extracted_text,
            "summary": summary,
            "medical_entities": entities,
            "metadata": {
                "medical_record_id": medical_record_id,
                "document_type": document_type,
                "word_count": len(extracted_text.split()),
                "summary_word_count": len(summary.split())
            }
        }
        
    except HTTPException:
        raise
    except Exception as e:
        try:
            if 'tmp_file_path' in locals():
                os.unlink(tmp_file_path)
        except:
            pass
        raise HTTPException(status_code=500, detail=f"Document processing failed: {str(e)}")

if __name__ == "__main__":
    uvicorn.run(app, host="0.0.0.0", port=5000)