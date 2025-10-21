<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto_MGR;
use Illuminate\Support\Facades\DB;

/**
 * Seeder para poblar la tabla productos_mgr con datos de prueba
 * 
 * Este seeder crea productos de ejemplo para demostrar
 * el funcionamiento de la aplicación.
 * 
 * @author MGR
 * @date 2024-10-21
 */
class ProductoMGRSeeder extends Seeder
{
    /**
     * Ejecutar el seeder
     *
     * @return void
     */
    public function run(): void
    {
        // Limpiar la tabla antes de insertar (opcional)
        DB::table('productos_mgr')->truncate();

        // Array de productos de ejemplo
        $productos = [
            [
                'nombre' => 'Laptop HP ProBook 450 G9',
                'descripcion' => 'Potente laptop empresarial con procesador Intel Core i7 de 12ª generación, 16GB de RAM DDR4, SSD de 512GB NVMe, pantalla Full HD de 15.6 pulgadas y tarjeta gráfica Intel Iris Xe. Ideal para profesionales que requieren alto rendimiento en multitarea, programación y diseño.',
                'precio' => 899.99,
                'stock' => 15,
            ],
            [
                'nombre' => 'Mouse Inalámbrico Logitech MX Master 3',
                'descripcion' => 'Mouse ergonómico premium con sensor de alta precisión de 4000 DPI, batería recargable con duración de 70 días, conexión Bluetooth o USB, rueda de desplazamiento electromagnética MagSpeed y 7 botones personalizables. Perfecto para diseñadores y usuarios que buscan máxima productividad.',
                'precio' => 89.99,
                'stock' => 45,
            ],
            [
                'nombre' => 'Teclado Mecánico Corsair K95 RGB',
                'descripcion' => 'Teclado gaming de alta gama con switches Cherry MX Speed, retroiluminación RGB por tecla totalmente personalizable, reposamanos desmontable, 6 teclas macro dedicadas y construcción en aluminio anodizado. Incluye rueda multimedia y controles dedicados. Ideal para gamers exigentes.',
                'precio' => 179.99,
                'stock' => 8,
            ],
            [
                'nombre' => 'Monitor Samsung Odyssey G5 27"',
                'descripcion' => 'Monitor gaming curvo de 27 pulgadas con resolución QHD (2560x1440), tasa de refresco de 144Hz, tiempo de respuesta de 1ms, compatibilidad con AMD FreeSync Premium, panel VA con ángulo de visión amplio y soporte ajustable en altura. Experiencia inmersiva garantizada.',
                'precio' => 349.99,
                'stock' => 12,
            ],
            [
                'nombre' => 'Webcam Logitech C920 HD Pro',
                'descripcion' => 'Cámara web Full HD 1080p a 30fps con enfoque automático, corrección de luz HD, micrófono estéreo con reducción de ruido y lente de cristal de alta calidad. Compatible con Windows, Mac y Chrome OS. Perfecta para videollamadas profesionales, streaming y creación de contenido.',
                'precio' => 79.99,
                'stock' => 23,
            ],
            [
                'nombre' => 'Disco Duro Externo WD My Passport 2TB',
                'descripcion' => 'Disco duro portátil con 2TB de capacidad, conexión USB 3.0 para transferencias rápidas de hasta 5Gbps, cifrado por hardware con protección por contraseña, software de backup automático incluido y diseño compacto. Disponible en múltiples colores. Garantía de 3 años.',
                'precio' => 69.99,
                'stock' => 34,
            ],
            [
                'nombre' => 'Auriculares Sony WH-1000XM5',
                'descripcion' => 'Auriculares inalámbricos premium con cancelación de ruido líder en la industria, audio de alta resolución con LDAC, batería de hasta 30 horas, carga rápida (3 min = 3 horas), 8 micrófonos para llamadas cristalinas y controles táctiles intuitivos. Incluye estuche de transporte.',
                'precio' => 399.99,
                'stock' => 6,
            ],
            [
                'nombre' => 'Router TP-Link Archer AX73 WiFi 6',
                'descripcion' => 'Router de doble banda con tecnología WiFi 6 (802.11ax), velocidades de hasta 5400 Mbps, 6 antenas de alto rendimiento, puerto WAN/LAN de 2.5 Gbps, 4 puertos Gigabit, procesador de triple núcleo, compatible con OneMesh y control parental avanzado. Cobertura para hogares grandes.',
                'precio' => 129.99,
                'stock' => 19,
            ],
            [
                'nombre' => 'Tablet Samsung Galaxy Tab S8',
                'descripcion' => 'Tablet premium de 11 pulgadas con pantalla LTPS TFT de 120Hz, procesador Snapdragon 8 Gen 1, 8GB RAM, 128GB almacenamiento expandible, S Pen incluido, cuatro altavoces AKG con Dolby Atmos, batería de 8000mAh y cámara dual trasera de 13MP+6MP. Multitarea profesional.',
                'precio' => 649.99,
                'stock' => 0,
            ],
            [
                'nombre' => 'Hub USB-C Anker PowerExpand Elite',
                'descripcion' => 'Hub multipuerto de 13 en 1 con carga PD de 85W, salida HDMI 4K a 60Hz, puerto Ethernet Gigabit, ranuras SD/microSD, 4 puertos USB 3.0, 2 puertos USB-C, entrada de audio de 3.5mm y diseño de aluminio premium. Solución completa para MacBook y laptops USB-C.',
                'precio' => 199.99,
                'stock' => 27,
            ],
            [
                'nombre' => 'Micrófono Blue Yeti X',
                'descripcion' => 'Micrófono de condensador USB profesional con 4 patrones de captación (cardioide, bidireccional, omnidireccional, estéreo), medidor LED de nivel de audio, perilla de control inteligente, salida de audífonos sin latencia y filtro de alta resolución de 24-bit/48kHz. Ideal para podcasting y streaming.',
                'precio' => 169.99,
                'stock' => 11,
            ],
            [
                'nombre' => 'SSD Samsung 980 PRO 1TB',
                'descripcion' => 'Unidad de estado sólido NVMe M.2 PCIe 4.0 x4 con velocidades de lectura de hasta 7000 MB/s y escritura de 5000 MB/s, controlador Elpis de última generación, tecnología V-NAND de 3 bits MLC, disipador térmico incluido y software Samsung Magician para optimización. 5 años de garantía.',
                'precio' => 149.99,
                'stock' => 0,
            ],
        ];

        // Insertar cada producto en la base de datos
        foreach ($productos as $producto) {
            Producto_MGR::create($producto);
        }

        // Mensaje de confirmación
        $this->command->info('✓ Se han creado ' . count($productos) . ' productos correctamente.');
    }
}
