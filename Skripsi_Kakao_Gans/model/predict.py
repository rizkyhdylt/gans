import os
os.environ['TF_CPP_MIN_LOG_LEVEL'] = '3' 

import sys
import json
import warnings
import logging

warnings.filterwarnings('ignore')
logging.getLogger('tensorflow').setLevel(logging.FATAL)

import tensorflow as tf
tf.get_logger().setLevel('ERROR')

from tensorflow.keras.preprocessing import image
import numpy as np

MOBILENET_FILE = 'model_mobilenet_terbaik.keras' 
MOBILENET_SIZE = (224, 224)
MOBILENET_CLASSES = ['Black Pod Rot', 'Bukan Kakao', 'Monilia', 'Pod Borer', 'Sehat']

CNN_FILE = 'model_cnn_terbaik.keras' 
CNN_SIZE = (224, 224)
CNN_CLASSES = ['Black Pod Rot', 'Bukan Kakao', 'Monilia', 'Pod Borer', 'Sehat']

def prediksi_gambar(file_path, model_type='mobilenet'):
    
    # --- PILIH KONFIGURASI ---
    if model_type == 'cnn':
        model_file = CNN_FILE
        img_size = CNN_SIZE
        class_names = CNN_CLASSES
    else:
        model_file = MOBILENET_FILE
        img_size = MOBILENET_SIZE
        class_names = MOBILENET_CLASSES

    model_path = os.path.join(os.path.dirname(__file__), model_file)

    if not os.path.exists(model_path):
        print(json.dumps({'error': f'File model tidak ditemukan: {model_file}'}))
        return

    try:
        # --- LOAD MODEL ---
        try:
            model = tf.keras.models.load_model(model_path, compile=False)
        except Exception as e:
            print(json.dumps({'error': f'Gagal memuat model {model_file}: {str(e)}'}))
            return
        
        # --- PROSES GAMBAR ---
        img = image.load_img(file_path, target_size=img_size)
        img_array = image.img_to_array(img)
        img_batch = np.expand_dims(img_array, axis=0)
        
        # --- PREDIKSI ---
        prediksi = model.predict(img_batch, verbose=0)
        skor = prediksi[0]
        
        # --- AMBIL HASIL ---
        index_tertinggi = np.argmax(skor)
        
        if index_tertinggi >= len(class_names):
             print(json.dumps({'error': f'Index {index_tertinggi} di luar jangkauan kelas.'}))
             return

        raw_label = class_names[index_tertinggi]
        kepercayaan = 100 * np.max(skor)

        # --- OUTPUT JSON STANDAR ---
        result_dict = {
            'penyakit': raw_label,     
            'raw_penyakit': raw_label,    
            'kepercayaan': float(kepercayaan),
            'model_used': model_type
        }
        
        print(json.dumps(result_dict))

    except Exception as e:
        print(json.dumps({'error': f'Error sistem Python: {str(e)}'}))

if __name__ == '__main__':
    if len(sys.argv) > 1:
        lokasi_gambar = sys.argv[1]
        jenis_model = sys.argv[2] if len(sys.argv) > 2 else 'mobilenet'
        
        prediksi_gambar(lokasi_gambar, jenis_model)
    else:
        print(json.dumps({'error': 'Tidak ada path gambar.'}))