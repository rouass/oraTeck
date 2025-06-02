import PyPDF2
import pdfplumber
from docx import Document as DocxDocument

class TextExtractor:
    
    def extract_from_file(self, file_path: str, mime_type: str) -> str:
        try:
            if 'pdf' in mime_type.lower():
                return self._extract_from_pdf(file_path)
            elif 'word' in mime_type.lower() or 'document' in mime_type.lower():
                return self._extract_from_docx(file_path)
            elif 'text' in mime_type.lower():
                return self._extract_from_txt(file_path)
            else:
                raise ValueError(f"Unsupported file type: {mime_type}")
        except Exception as e:
            raise Exception(f"Text extraction failed: {str(e)}")

    def _extract_from_pdf(self, file_path: str) -> str:
        text = ""
        try:
            with pdfplumber.open(file_path) as pdf:
                for page in pdf.pages:
                    page_text = page.extract_text()
                    if page_text:
                        text += page_text + "\n"
        except Exception:
            try:
                with open(file_path, 'rb') as file:
                    pdf_reader = PyPDF2.PdfReader(file)
                    for page in pdf_reader.pages:
                        text += page.extract_text() + "\n"
            except Exception as e:
                raise Exception(f"PDF extraction failed: {str(e)}")
        
        return self._clean_text(text)

    def _extract_from_docx(self, file_path: str) -> str:
        try:
            doc = DocxDocument(file_path)
            text = ""
            for paragraph in doc.paragraphs:
                text += paragraph.text + "\n"
            return self._clean_text(text)
        except Exception as e:
            raise Exception(f"DOCX extraction failed: {str(e)}")

    def _extract_from_txt(self, file_path: str) -> str:
        try:
            with open(file_path, 'r', encoding='utf-8') as file:
                return self._clean_text(file.read())
        except UnicodeDecodeError:
            for encoding in ['latin-1', 'cp1252']:
                try:
                    with open(file_path, 'r', encoding=encoding) as file:
                        return self._clean_text(file.read())
                except:
                    continue
            raise Exception("Could not decode text file")

    def _clean_text(self, text: str) -> str:
        if not text:
            return ""
        
        text = ' '.join(text.split())
        text = text.replace('\x00', '')
        text = text.replace('\ufffd', '')
        
        lines = text.split('\n')
        cleaned_lines = []
        
        for line in lines:
            line = line.strip()
            if len(line) > 3:
                cleaned_lines.append(line)
        
        return '\n'.join(cleaned_lines)