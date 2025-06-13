FROM python:3.11-slim

WORKDIR /app

RUN apt-get update && apt-get install -y \
    curl \
    && rm -rf /var/lib/apt/lists/* \
    && apt-get clean

COPY <<EOF requirements-ultra-light.txt
fastapi==0.104.1
uvicorn[standard]==0.24.0
python-multipart==0.0.6

transformers==4.35.2
tokenizers==0.15.0
torch==2.1.0+cpu --index-url https://download.pytorch.org/whl/cpu

PyPDF2==3.0.1
python-docx==1.1.0

pydantic==2.5.0
requests==2.31.0
numpy==1.24.4

psutil==5.9.6
regex==2023.10.3
EOF

RUN pip install --upgrade pip --no-cache-dir

RUN pip install --no-cache-dir torch==2.1.0+cpu --index-url https://download.pytorch.org/whl/cpu
RUN pip install --no-cache-dir -r requirements-ultra-light.txt

RUN python -c "\
from transformers import pipeline\
import os\
os.environ['TRANSFORMERS_CACHE'] = '/app/models'\
print('Pre-downloading ultra-light model...')\
try:\
    pipeline('summarization', model='sshleifer/distilbart-cnn-6-6', device=-1)\
    print('Model downloaded successfully!')\
except Exception as e:\
    print(f'Model download failed: {e}')\
    print('Will use rule-based fallback')\
"

RUN mkdir -p extractors summarizers models

COPY . .

ENV TRANSFORMERS_CACHE=/app/models
ENV TOKENIZERS_PARALLELISM=false
ENV PYTHONUNBUFFERED=1
ENV PYTHONPATH=/app
ENV HF_HUB_DISABLE_PROGRESS_BARS=1
ENV TRANSFORMERS_VERBOSITY=error
ENV TRANSFORMERS_OFFLINE=1
ENV HF_HUB_OFFLINE=1

EXPOSE 5000

HEALTHCHECK --interval=15s --timeout=5s --start-period=30s --retries=2 \
    CMD curl -f http://localhost:5000/health || exit 1

CMD ["python", "-m", "uvicorn", "main:app", "--host", "0.0.0.0", "--port", "5000", "--workers", "1", "--log-level", "info"]