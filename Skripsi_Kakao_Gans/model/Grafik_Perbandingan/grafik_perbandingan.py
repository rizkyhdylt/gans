import pandas as pd
import matplotlib.pyplot as plt
import os

FILE_CNN = '../Log_Training/log_cnn.csv'
FILE_MOBILENET = '../Log_Training/log_mobilenet.csv'

def plot_comparison():
    if not os.path.exists(FILE_CNN) or not os.path.exists(FILE_MOBILENET):
        print("Error: File log tidak ditemukan!")
        print(f"Pastikan '{FILE_CNN}' dan '{FILE_MOBILENET}' ada di folder ini.")
        print("Tips: Jalankan dulu skrip training 'train_cnn_full.py' dan 'train_mobilenet_full.py'.")
        return

    data_cnn = pd.read_csv(FILE_CNN)
    data_mobilenet = pd.read_csv(FILE_MOBILENET)

    epochs_cnn = range(1, len(data_cnn) + 1)
    epochs_mobilenet = range(1, len(data_mobilenet) + 1)

    plt.figure(figsize=(14, 6))

    plt.subplot(1, 2, 1)
    
    plt.plot(epochs_cnn, data_cnn['accuracy'], 'b--', alpha=0.6, label='CNN Train')
    plt.plot(epochs_cnn, data_cnn['val_accuracy'], 'b-', linewidth=2, label='CNN Validasi')
    
    plt.plot(epochs_mobilenet, data_mobilenet['accuracy'], 'r--', alpha=0.6, label='MobileNet Train')
    plt.plot(epochs_mobilenet, data_mobilenet['val_accuracy'], 'r-', linewidth=2, label='MobileNet Validasi')

    plt.title('Perbandingan Akurasi: CNN Biasa vs MobileNetV2', fontsize=14)
    plt.xlabel('Epoch', fontsize=12)
    plt.ylabel('Akurasi (0-1)', fontsize=12)
    plt.grid(True, linestyle='--', alpha=0.7)
    plt.legend(loc='lower right')

    plt.subplot(1, 2, 2)
    
    # Garis CNN
    plt.plot(epochs_cnn, data_cnn['loss'], 'b--', alpha=0.6, label='CNN Train')
    plt.plot(epochs_cnn, data_cnn['val_loss'], 'b-', linewidth=2, label='CNN Validasi')
    
    # Garis MobileNet
    plt.plot(epochs_mobilenet, data_mobilenet['loss'], 'r--', alpha=0.6, label='MobileNet Train')
    plt.plot(epochs_mobilenet, data_mobilenet['val_loss'], 'r-', linewidth=2, label='MobileNet Validasi')

    plt.title('Perbandingan Loss: CNN Biasa vs MobileNetV2', fontsize=14)
    plt.xlabel('Epoch', fontsize=12)
    plt.ylabel('Loss (Semakin rendah semakin bagus)', fontsize=12)
    plt.grid(True, linestyle='--', alpha=0.7)
    plt.legend(loc='upper right')

    plt.tight_layout()
    
    output_img = 'grafik_perbandingan.png'
    plt.savefig(output_img, dpi=300)
    print(f"Grafik berhasil dibuat dan disimpan sebagai '{output_img}'")
    plt.show()

if __name__ == '__main__':
    plot_comparison()