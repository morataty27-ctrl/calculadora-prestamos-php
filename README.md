# Calculadora de Préstamos - Financia+

Aplicación web académica desarrollada en PHP mediante Programación Orientada a Objetos (POO). Permite estimar el interés simple, el total a pagar y la cuota mensual aproximada de un préstamo.

## Tecnologías utilizadas
- PHP 8 o superior.
- HTML5.
- CSS3.
- Git y GitHub para el control de versiones y publicación del código.

## Funcionalidades
- Formulario para monto, tasa anual y plazo en meses.
- Validación de campos obligatorios, tipos numéricos y rangos permitidos.
- Cálculo de interés simple, total y cuota mensual.
- Presentación clara y adaptable a dispositivos móviles.
- Protección básica mediante token CSRF, escape de salida HTML y configuración segura de cookies de sesión.
- Los datos ingresados no se guardan en una base de datos.

## Estructura del proyecto
```text
calculadora-prestamos/
├── index.php
├── clases/
│   └── Prestamo.php
├── css/
│   └── estilos.css
├── README.md
└── .gitignore
```

## Fórmulas utilizadas
Interés simple:

`I = C × (r / 100) × (t / 12)`

Total a pagar:

`Total = C + I`

Cuota mensual aproximada:

`Cuota = Total / t`

Donde C es el capital, r es la tasa anual porcentual y t es el plazo en meses.

## Clase Prestamo
La clase `Prestamo` contiene tres atributos privados: `monto`, `tasaInteres` y `plazo`. Su constructor recibe y valida los datos. Los métodos públicos son:
- `calcularInteres()`: obtiene el interés simple.
- `calcularTotalPagar()`: suma el capital y el interés.
- `calcularCuotaMensual()`: divide el total para el plazo.
- `obtenerResumen()`: devuelve los datos y resultados en un arreglo asociativo.

El uso de atributos privados y métodos públicos demuestra encapsulamiento.

## Cómo ejecutar localmente
1. Instala PHP 8 o superior, o instala XAMPP.
2. Copia la carpeta `calculadora-prestamos` dentro de `htdocs` si utilizas XAMPP.
3. Inicia Apache desde el panel de XAMPP.
4. Abre `http://localhost/calculadora-prestamos/` en el navegador.

También puedes ejecutar desde una terminal, ubicándote en la carpeta del proyecto:

`php -S localhost:8000`

Luego visita `http://localhost:8000`.

## Prueba de ejemplo
Con un monto de $5,000, una tasa anual de 16% y un plazo de 12 meses:
- Interés generado: $800.00
- Total a pagar: $5,800.00
- Cuota mensual aproximada: $483.33

## Publicación
URL del sitio publicado: https://calculadora-prestamos.rf.gd/index.php

Repositorio GitHub: https://github.com/morataty27-ctrl/calculadora-prestamos-php

## Consideraciones
Este proyecto es un simulador académico que aplica interés simple. No representa una oferta de crédito real ni incluye seguros, comisiones, impuestos u otros cargos financieros.
