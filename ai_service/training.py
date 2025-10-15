import pandas as pd
from sklearn.pipeline import Pipeline
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.compose import ColumnTransformer
from sklearn.preprocessing import OneHotEncoder
from sklearn.tree import DecisionTreeClassifier
import joblib
import warnings

# Mengabaikan peringatan yang tidak relevan dari library Excel
warnings.filterwarnings('ignore', category=UserWarning, module='openpyxl')

print("Memulai proses training model...")

# --- KONFIGURASI (Sesuaikan jika perlu) ---
NAMA_FILE_EXCEL = 'PAJAK 2024 TOTAL.xlsx'
NAMA_SHEET = 'PAJAK REKANAN'
# Data Anda dimulai dari baris ke-11, jadi kita lewati 10 baris header & formatting
BARIS_AWAL = 10 
# -----------------------------------------

# --- PERBAIKAN UTAMA: Definisikan nama kolom secara manual ---
# Nama kolom ini harus sesuai urutan di file Excel Anda dari kiri ke kanan
NAMA_KOLOM = [
    'No', 'Tgl', 'Uraian', 
    'PPh 21', 'PPh 22', 'PPh 23', 'PPh 4 (2)', 'PPn', 'Pajak Daerah', 
    'Jml_Penerimaan', 
    'PPh 21_out', 'PPh 22_out', 'PPh 23_out', 'PPh 4 (2)_out', 'PPn_out', 'Pajak Daerah_out', 
    'Jml_Pengeluaran', 'Saldo'
]

# 1. Muat Data Langsung dari File Excel (tanpa header)
try:
    df_raw = pd.read_excel(
        NAMA_FILE_EXCEL, 
        sheet_name=NAMA_SHEET, 
        skiprows=BARIS_AWAL, 
        header=None, # Abaikan header dari file
        names=NAMA_KOLOM # Gunakan nama kolom manual kita
    )
    print(f"File '{NAMA_FILE_EXCEL}' sheet '{NAMA_SHEET}' berhasil dimuat.")
except FileNotFoundError:
    print(f"Error: File '{NAMA_FILE_EXCEL}' tidak ditemukan. Pastikan file sudah ada di folder 'ai_service'.")
    exit()
except Exception as e:
    print(f"Error saat membaca file Excel: {e}")
    exit()

# 2. Proses dan Transformasi Data
print("Memproses dan membersihkan data...")
training_data = []

kolom_pajak = ['PPh 21', 'PPh 22', 'PPh 23', 'PPh 4 (2)', 'PPn', 'Pajak Daerah']

for index, row in df_raw.iterrows():
    # Akses kolom dengan nama yang sudah kita definisikan
    uraian = str(row.get('Uraian', '')) # .get() lebih aman dari error
    
    if pd.isna(uraian) or not uraian or 'JML' in uraian.upper():
        continue

    klasifikasi_list = []
    nilai_total = 0

    for pajak in kolom_pajak:
        nilai_pajak = row.get(pajak, 0)
        if pd.notna(nilai_pajak) and isinstance(nilai_pajak, (int, float)) and nilai_pajak > 0:
            klasifikasi_list.append(pajak)
            nilai_total += nilai_pajak

    if klasifikasi_list:
        klasifikasi_final = " & ".join(klasifikasi_list)
        training_data.append({
            'uraian': uraian,
            'nilai_transaksi': nilai_total,
            'status_pkp': 'PKP',
            'klasifikasi_pajak': klasifikasi_final
        })

df = pd.DataFrame(training_data)

if df.empty:
    print("Error: Tidak ada data valid yang bisa diproses dari file Excel. Cek isi file dan konfigurasi.")
    exit()
    
print(f"Data berhasil diproses. Jumlah data training valid: {len(df)}")

# 3. Definisikan Fitur (X) dan Target (y)
X = df[['uraian', 'nilai_transaksi', 'status_pkp']]
y = df['klasifikasi_pajak']

# 4. Buat Preprocessor dan Pipeline Model
preprocessor = ColumnTransformer(
    transformers=[
        ('text', TfidfVectorizer(max_features=5000), 'uraian'),
        ('cat', OneHotEncoder(handle_unknown='ignore'), ['status_pkp'])
    ],
    remainder='passthrough'
)

model = Pipeline(steps=[
    ('preprocessor', preprocessor),
    ('classifier', DecisionTreeClassifier(random_state=42))
])

# 5. Latih Model
print("Melatih model Decision Tree...")
model.fit(X, y)
print("Model berhasil dilatih!")

# 6. Simpan Model
joblib.dump(model, 'model_pajak.joblib')
print("Model berhasil disimpan ke dalam file 'model_pajak.joblib'.")