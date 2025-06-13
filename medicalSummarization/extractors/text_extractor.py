import os
import PyPDF2
import docx
from typing import Optional
import mimetypes

class TextExtractor:
    def __init__(self):
        pass
    
    def extract_from_file(self, file_path: str, content_type: Optional[str] = None) -> str:
        try:
            if content_type is None:
                content_type, _ = mimetypes.guess_type(file_path)
            
            _, ext = os.path.splitext(file_path.lower())
            
            if content_type == 'application/pdf' or ext == '.pdf':
                return self._extract_from_pdf(file_path)
            elif content_type in ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 
                                'application/msword'] or ext in ['.docx', '.doc']:
                return self._extract_from_docx(file_path)
            elif content_type == 'text/plain' or ext == '.txt':
                return self._extract_from_txt(file_path)
            else:
                return self._extract_from_txt(file_path)
                
        except Exception as e:
            raise Exception(f"Failed to extract text from file: {str(e)}")
    
    def _extract_from_pdf(self, file_path: str) -> str:
        try:
            text = ""
            with open(file_path, 'rb') as file:
                pdf_reader = PyPDF2.PdfReader(file)
                for page in pdf_reader.pages:
                    text += page.extract_text() + "\n"
            return text.strip()
        except Exception as e:
            raise Exception(f"Failed to extract text from PDF: {str(e)}")
    
    def _extract_from_docx(self, file_path: str) -> str:
        try:
            doc = docx.Document(file_path)
            text = ""
            for paragraph in doc.paragraphs:
                text += paragraph.text + "\n"
            return text.strip()
        except Exception as e:
            raise Exception(f"Failed to extract text from DOCX: {str(e)}")
    
    def _extract_from_txt(self, file_path: str) -> str:
        try:
            with open(file_path, 'r', encoding='utf-8') as file:
                return file.read().strip()
        except UnicodeDecodeError:
            try:
                with open(file_path, 'r', encoding='latin-1') as file:
                    return file.read().strip()
            except Exception as e:
                raise Exception(f"Failed to read text file with multiple encodings: {str(e)}")
        except Exception as e:
            raise Exception(f"Failed to extract text from TXT: {str(e)}")