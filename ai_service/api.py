from flask import Flask, request, jsonify
import joblib
import pandas as pd

# Inisialisasi aplikasi Flask
app = Flask(__name__)

# --- Muat Model yang Sudah Dilatih saat Aplikasi Pertama Kali Dijalankan ---
try:
    print("Memuat model machine learning...")
    model = joblib.load('model_pajak.joblib')
    print("Model berhasil dimuat.")
except FileNotFoundError:
    print("ERROR: File 'model_pajak.joblib' tidak ditemukan.")
    print("Silakan jalankan 'python training.py' terlebih dahulu untuk membuat model.")
    model = None

# Definisikan endpoint API untuk prediksi
@app.route('/predict', methods=['POST'])
def predict():
    # Cek apakah model sudah berhasil dimuat
    if model is None:
        return jsonify({'error': 'Model tidak tersedia. Lakukan training terlebih dahulu.'}), 500

    try:
        # Ambil data JSON yang dikirim oleh PHP
        data = request.get_json()
        
        # Buat DataFrame dari data input agar formatnya sama seperti saat training
        input_df = pd.DataFrame([data])
        
        # Lakukan prediksi menggunakan model yang sudah dilatih
        prediction = model.predict(input_df)

        # Kembalikan hasil prediksi (ambil elemen pertama dari hasil array)
        return jsonify({'prediksi': prediction[0]})

    except Exception as e:
        # Jika terjadi error (misal: data input tidak lengkap)
        return jsonify({'error': str(e)}), 400

# Jalankan server Flask
if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000, debug=True)