# cinepluss
sofware básico sobre el cobro y venta  de un cine creado en python con wxGlade este tiene un diseño de 4 ventanas
creada por alumnos de Bachilleroto.

Ventana Inicio de Sesión (login)
--El sistema  debe tener una pantalla de inicio de sesión.
--Para este proyecto, el inicio de seción se hara con datos preestablecidos (por ejemplo, usuario: ccajero y contraseña: 123). no es nesesario implementar una base de datos.

Ventana de Boletos (taquilla)
--El sistema debe pedir al empleado seleccionar la pelicula, el horario y la sala.

"la hora de la desaparicion" 14:00, 17:00, 20:00 Sala 1
"La hermanastra fea" 13:30, 16:30, 19:30 Sala 2
"Gigantes de hierro" 15:00, 18:00, 21:00 Sala 3

--Se debe espesificar la cantidad de boletos.
--se debe indicar si los boletos son para adultos o para menores de edad, ya que el precio es diferente (adultos $90, menores de edad $80).
--Al finalizar la selaccion de boletos, el sistema debe mostrar un resumen de los boletos y calcular rl subtotal de la taquilla.

Venta de Productos (Dulceria)
--Después de la taquilla, el sistema debe greguntar si el cliente desea comprar productos de la dulceria.
--Si la respuesta es afirmativa, el sistema debe llevar al empleadoa una nueva pantalla.
--En esta pantalla, se debe mostrar tres combos prestablecidos:

"Básico" $75 (Palomitas chicas + Refresco chico)
"Cuates" $130 (Palomitas medianas + 2 refrescos medianos)
"Familiar" $200 (Palomitas grandes + 3 refrescos grandes + dulces)

--Por cada combo, el sistema debe mostrar su precio, el contenido y una imagen alusiva.
--Tambien se debe permitir la venta de productos individuales:
* Palomitas: Tamaño chico $30, mediano $50 y grande $70.
* Refrescos: Sabores Cola, Sprite, Manzana, en tamaño chico $25, mediano $40 y grande $60.
-- El empleado debe poder indincar la cantidad de cada combo o producto individual.

Resumen de la compra y cobro (Panntalla final)
--Al finalizar la seleccion de productos de Dulceria, el sistema debe mostrar una  ventana de resumen.
--Esta ventana  debe incluir un desglose de la compra:
--Seccion "Taquilaa" con los boletos commprados y su subtotal.
--Seccion "Dulceria" con los combos y productos individuales, y su subtotal.
--Finalmente, el sistema debe mostrar el costo total la compra (taquilla + dulceria).
