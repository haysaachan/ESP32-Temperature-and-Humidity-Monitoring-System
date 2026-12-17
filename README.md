# ESP32 Temperature and Humidity Monitoring System

An Internet of Things (IoT) project that uses an ESP32 and DHT11 sensor to monitor room temperature and humidity. Sensor readings are transmitted to a web server through Wi-Fi using HTTP POST requests and stored in a MySQL database.

## Project Overview

This project allows users to monitor room environmental conditions through a web-based monitoring system.

The ESP32 reads temperature and humidity data from the DHT11 sensor, then sends the readings to a PHP API. The server validates the incoming data and stores it in a MySQL database, where it can be accessed through a web interface.

## Features

- Real-time temperature and humidity data collection.
- ESP32 Wi-Fi connectivity.
- HTTP POST communication with a PHP API.
- API key authentication.
- MySQL database integration.
- Web-based temperature and humidity monitoring.
- Display of the latest sensor readings.
- Historical data records.
- CSV data export.

## Hardware Components

| Component | Description |
|---|---|
| ESP32 Dev Module | Main microcontroller |
| DHT11 | Temperature and humidity sensor |
| Breadboard | Circuit connection |
| Jumper Wires | Electrical connections |
| LED | Additional circuit component |
| 220 Ohm Resistor | LED resistor |
| USB Type-C Cable | Power and programming |

## Circuit Connections

The DHT11 sensor is connected to the ESP32 as follows:

| DHT11 Pin | ESP32 Pin |
|---|---|
| VCC | 3V3 |
| DATA | GPIO 32 |
| GND | GND |

The LED and resistor are also installed on the breadboard but are not controlled by the program in this experiment.

## Software and Technologies

- Arduino IDE
- C++ (ESP32 Arduino Framework)
- PHP
- MySQL
- HTML
- Bootstrap 5
- HTTP REST API
- Wi-Fi

## Project Structure

```text
esp32-temperature-humidity-monitoring/
│
├── firmware/
│   └── esp32_dht11.ino
│
├── server/
│   ├── api.php
│   ├── koneksi.php
│   └── index.php
│
├── docs/
│   ├── circuit.jpg
│   ├── serial-monitor.png
│   └── dashboard.png
│
├── database.sql
├── .gitignore
└── README.md
```

## How It Works

1. The ESP32 connects to a Wi-Fi network.
2. The DHT11 sensor reads the current temperature and humidity.
3. The ESP32 converts the readings into JSON format.
4. The data is sent to the PHP API using an HTTP POST request.
5. The API validates the API key and sensor values.
6. Valid readings are stored in the MySQL database.
7. The web interface displays the latest readings and historical records.

The ESP32 sends sensor readings every 60 seconds, while the PHP monitoring page automatically refreshes every 30 seconds.

## Installation and Setup

### 1. Hardware Setup

Connect the ESP32 and DHT11 sensor according to the circuit connection table above.

### 2. ESP32 Configuration

Install the following Arduino libraries:

- WiFi (ESP32)
- HTTPClient (ESP32)
- DHT Sensor Library by Adafruit

Configure your Wi-Fi credentials, API endpoint, and API key in the ESP32 firmware before uploading the program.

### 3. Database Setup

1. Create a MySQL database named `web_iot`.
2. Create the `readings` table using the provided `database.sql`.
3. Configure your database credentials in `koneksi.php`.

### 4. Server Setup

1. Place the PHP files inside your local or hosted PHP server directory.
2. Configure the API key to match the ESP32 firmware.
3. Make sure the API endpoint is accessible from the ESP32 network.
4. Open `index.php` through your web server to access the monitoring page.

## Experimental Results

The system successfully collected temperature and humidity readings from the DHT11 sensor and transmitted them to the web server.

The monitoring results recorded during the experiment were:

| Parameter | Latest | Minimum | Average | Maximum |
|---|---:|---:|---:|---:|
| Temperature | 21.8 °C | 21.8 °C | 22.4 °C | 23.0 °C |
| Humidity | 59.0% | 59.0% | 61.9% | 64.0% |

The experiment demonstrated successful communication between the ESP32, PHP server, MySQL database, and web monitoring interface.

## Author

**Ketut Sania Trinovi Ananda Suardana**

Computer Systems Student  
ITB STIKOM Bali

## License

This project was developed for an Internet of Things practical course at ITB STIKOM Bali.
