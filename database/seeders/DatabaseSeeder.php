<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        $mcCategory = \App\Models\Category::create([
            'name' => 'Microcontrollers',
            'slug' => 'microcontrollers',
            'description' => 'Boards like Arduino, ESP32, ESP8266, etc.'
        ]);

        $sensorCategory = \App\Models\Category::create([
            'name' => 'Sensors',
            'slug' => 'sensors',
            'description' => 'Various sensors for IoT projects.'
        ]);

        $moduleCategory = \App\Models\Category::create([
            'name' => 'Modules & Shields',
            'slug' => 'modules-shields',
            'description' => 'Relays, motor drivers, and other modules.'
        ]);

        \App\Models\Product::create([
            'category_id' => $mcCategory->id,
            'name' => 'Arduino Uno R3',
            'slug' => 'arduino-uno-r3',
            'description' => 'The classic Arduino Uno R3 development board.',
            'price' => 150000,
            'stock' => 50,
        ]);

        \App\Models\Product::create([
            'category_id' => $mcCategory->id,
            'name' => 'ESP32 Development Board',
            'slug' => 'esp32-dev-board',
            'description' => 'Powerful ESP32 with WiFi and Bluetooth.',
            'price' => 85000,
            'stock' => 100,
        ]);

        \App\Models\Product::create([
            'category_id' => $sensorCategory->id,
            'name' => 'DHT22 Temperature & Humidity Sensor',
            'slug' => 'dht22-sensor',
            'description' => 'High precision digital temperature and humidity sensor.',
            'price' => 45000,
            'stock' => 200,
        ]);

        \App\Models\Product::create([
            'category_id' => $moduleCategory->id,
            'name' => '5V 4-Channel Relay Module',
            'slug' => '5v-4ch-relay',
            'description' => 'Control high voltage devices with your microcontroller.',
            'price' => 35000,
            'stock' => 150,
        ]);
        
        \App\Models\Product::create([
            'category_id' => $sensorCategory->id,
            'name' => 'HC-SR04 Ultrasonic Sensor',
            'slug' => 'hc-sr04-ultrasonic',
            'description' => 'Distance measuring sensor module.',
            'price' => 15000,
            'stock' => 300,
        ]);
    }
}
