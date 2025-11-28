<htlm>
<head>
<title>carros</TITLE>
</head>

<body>

<h1>REGISTRO DE LA TABLA carros</h1>

<p>

<?php

echo "Identificador de carro: ";echo $_POST['id_carro']; echo "<br>";

echo "marca: ";echo $_POST['marca']; echo "<br>";

echo "anio: ";echo $_POST['anio']; echo "<br>";

echo "hora de compra: ";echo $_POST['hora_compra']; echo "<br>";

echo "precio: ";echo $_POST['precio']; echo "<br>";

echo "peso de la carga: ";echo $_POST['peso_carga']; echo "<br>";

echo "tipo: ";echo $_POST['tipo']; echo "<br>";

?>
<center>

<form action ="index.html" method="post">

<p><input type ="submit" value ="PAGINA PRINCIPAL" /></p>

</form>
</center>
</p>
</body>

</htlm>




