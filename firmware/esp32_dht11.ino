#include <WiFi.h>
#include <HTTPClient.h>
#include <DHT.h>
 
const char* ssid = "Saachan";
const char* password = "yeahmeh09";
const char* url = "http://202.10.42.140/api/readings";
const char* apiKey = "1f4d242abcddfb99a816a790a3502971bf21eb3e05ec231e4992a61c2704f26d";
DHT dht(32, DHT11);
 
void setup() {
  Serial.begin(115200);
  dht.begin();
  WiFi.mode(WIFI_STA);
  WiFi.begin(ssid, password);
  WiFi.setAutoReconnect(true);
  delay(3000);
}
 
void loop() {
  if (WiFi.status() != WL_CONNECTED) {
    Serial.println("Wi-Fi belum terhubung");
    WiFi.reconnect();
    delay(5000);
    return;
  }
  float t = dht.readTemperature();
  float h = dht.readHumidity();
  if (isnan(t) || isnan(h)) {
    Serial.println("Sensor gagal dibaca");
    delay(60000);
    return;
  }
  Serial.printf("Suhu %.1f C | RH %.1f %%\n", t, h);
  WiFiClient client;
  HTTPClient http;
  if (http.begin(client, url)) {
    http.addHeader("Content-Type", "application/json");
    http.addHeader("X-API-Key", apiKey);
    String json = "{\"temperature\":" + String(t, 1) +
                  ",\"humidity\":" + String(h, 1) + "}";
    int status = http.POST(json);
    Serial.printf("HTTP %d\n", status);
    http.end();
  }
  delay(60000);
}