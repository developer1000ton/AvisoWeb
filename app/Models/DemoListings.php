<?php

declare(strict_types=1);

/** Datos de muestra para la interfaz inicial; se reemplazarán por consultas PDO. */
function demoCategories(): array
{
    return [
        ['name' => 'Tecnología', 'icon' => 'bi-cpu', 'image' => 'photo-1517336714731-489689fd1ca8'],
        ['name' => 'Electrónica', 'icon' => 'bi-headphones', 'image' => 'photo-1505740420928-5e560c06d30e'],
        ['name' => 'Hogar', 'icon' => 'bi-house-heart', 'image' => 'photo-1555041469-a586c61ea9bc'],
        ['name' => 'Vehículos', 'icon' => 'bi-car-front', 'image' => 'photo-1552519507-da3b142c6e3d'],
        ['name' => 'Servicios', 'icon' => 'bi-tools', 'image' => 'photo-1558655146-d09347e92766'],
        ['name' => 'Inmuebles', 'icon' => 'bi-buildings', 'image' => 'photo-1600210492486-724fe5c67fb0'],
    ];
}

function demoListings(): array
{
    return [
        ['title' => 'MacBook Air M2 · 13 pulgadas', 'price' => 'Bs 6.800', 'location' => 'Sopocachi, La Paz', 'category' => 'Tecnología', 'icon' => 'bi-laptop', 'image' => 'photo-1517336714731-489689fd1ca8', 'featured' => true],
        ['title' => 'Cámara Sony Alpha a6400', 'price' => 'Bs 5.250', 'location' => 'Equipetrol, Santa Cruz', 'category' => 'Electrónica', 'icon' => 'bi-camera', 'image' => 'photo-1516035069371-29a1b244cc32', 'featured' => false],
        ['title' => 'Sala moderna de tres piezas', 'price' => 'Bs 3.400', 'location' => 'Cala Cala, Cochabamba', 'category' => 'Hogar', 'icon' => 'bi-house', 'image' => 'photo-1555041469-a586c61ea9bc', 'featured' => false],
        ['title' => 'Toyota Corolla 2018 · impecable', 'price' => 'Bs 92.000', 'location' => 'Centro, Tarija', 'category' => 'Vehículos', 'icon' => 'bi-car-front', 'image' => 'photo-1552519507-da3b142c6e3d', 'featured' => true],
        ['title' => 'Diseño de identidad para tu marca', 'price' => 'Desde Bs 450', 'location' => 'Servicio en línea', 'category' => 'Servicios', 'icon' => 'bi-palette', 'image' => 'photo-1558655146-d09347e92766', 'featured' => false],
        ['title' => 'Departamento luminoso de 2 dormitorios', 'price' => 'Bs 2.800 / mes', 'location' => 'Achumani, La Paz', 'category' => 'Inmuebles', 'icon' => 'bi-buildings', 'image' => 'photo-1600210492486-724fe5c67fb0', 'featured' => false],
    ];
}
