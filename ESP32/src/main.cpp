#include <Arduino.h>
#include <SPI.h>
#include <MFRC522.h>
#include <HX711.h>

// --- DEFINISI PIN ---
#define SS_PIN 21       // SDA RFID
#define RST_PIN 22      // Reset RFID
#define DT_PIN 32       // Data Load Cell
#define SCK_PIN 33      // Clock Load Cell
#define RELAY_PIN 4    // Relay (Active LOW)
#define LED_HIJAU 12    
#define LED_MERAH 14    

MFRC522 rfid(SS_PIN, RST_PIN);
HX711 scale;

// Ambang batas berat barang tertinggal (20 gram)
float weightThreshold = 20.0; 
float calibration_factor = 453.0; // Ubah sesuai angka kalibrasi Anda sebelumnya

void setup() {
  Serial.begin(115200);
  
  // 1. Setup Pin Output
  pinMode(RELAY_PIN, OUTPUT);
  pinMode(LED_HIJAU, OUTPUT);
  pinMode(LED_MERAH, OUTPUT);
  
  // Kunci pintu di awal (Relay Active-LOW -> HIGH = Terkunci)
  digitalWrite(RELAY_PIN, LOW); 
  
  // 2. Setup RFID
  SPI.begin(18, 19, 23, 21); // SCK, MISO, MOSI, SS
  rfid.PCD_Init();
  Serial.println("\n=== UJI COBA HARDWARE NITIP.IN ===");
  Serial.print("Status RFID: ");
  rfid.PCD_DumpVersionToSerial(); // Cek kesehatan RFID
  
  // 3. Setup Load Cell
  scale.begin(DT_PIN, SCK_PIN);
  scale.set_scale(calibration_factor);
  Serial.println("Mengkalibrasi Timbangan (Pastikan Loker Kosong!)...");
  delay(2000);
  scale.tare(); // Set 0 gram
  Serial.println("Timbangan Siap!");
  Serial.println("==================================\n");
}

void loop() {
  // --- A. BACA SENSOR BERAT & ATUR LED ---
  float currentWeight = scale.get_units(5); // Ambil rata-rata 5 bacaan
  if (currentWeight < 0) currentWeight = 0.0;
  
  if (currentWeight > weightThreshold) {
    digitalWrite(LED_MERAH, HIGH);
    digitalWrite(LED_HIJAU, LOW);
  } else {
    digitalWrite(LED_MERAH, LOW);
    digitalWrite(LED_HIJAU, HIGH);
  }

  // --- B. CEK SENSOR RFID ---
  if (rfid.PICC_IsNewCardPresent() && rfid.PICC_ReadCardSerial()) {
    Serial.println("\n[KARTU TERDETEKSI!]");
    
    // Buka Pintu (Relay LOW = Buka)
    Serial.println("Membuka Pintu Solenoid...");
    digitalWrite(RELAY_PIN, LOW); 
    
    // Tunggu 3 detik
    delay(3000); 
    
    // Kunci Kembali Pintu (Relay HIGH = Kunci)
    Serial.println("Mengunci Pintu Kembali...");
    digitalWrite(RELAY_PIN, HIGH);
    
    // Cek beban saat dikunci (Simulasi deteksi tertinggal)
    if (currentWeight > weightThreshold) {
       Serial.print("PERINGATAN: Pintu dikunci tapi masih ada beban: ");
       Serial.print(currentWeight);
       Serial.println(" gram!");
    } else {
       Serial.println("Loker aman, tidak ada barang tertinggal.");
    }
    
    // Hentikan pembacaan kartu saat ini agar tidak terpanggil berulang kali
    rfid.PICC_HaltA();
  }
  float berat = scale.get_units(5);
  // Kirim data ke Serial agar web bisa baca
  Serial.print("BERAT:");
  Serial.print(berat);
  Serial.println("|RFID:0");
  
  // Baca jika ada perintah dari web (misal 'T' untuk Tare)
  if (Serial.available()) {
    char cmd = Serial.read();
    if (cmd == 'T') {
      scale.tare();
    }
  }
  delay(100);

}