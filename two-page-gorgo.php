<?php
/*	STRONA CHRONIONA HASŁEM
	Wersja na wypadek kierowania na zahasłowaną stronę z innej strony przy pomocy formularza na samym dole
	Ten kod umieścic na początku strony
*/
	
if (!isset($_SERVER['HTTP_REFERER'])) {
	echo "Nic z tego";
	die;
}
 if (isset($_POST["gorgopass"])) {
	$password = htmlspecialchars($_POST["gorgopass"]);
	if ($password !== 'tajnehasło') {
		header('Location:' . $_SERVER['HTTP_REFERER']);
		die;
	}
 } else {
	header('Location:' . $_SERVER['HTTP_REFERER']);
	die;
 }

?>
<!-- Główna treść strony HTML -->
<main id="content">
	<h1>Zawartość gorgolikowej strony</h1>
	<p>Treść i inne loremy ipsumy</p>
</main>
<!-- Koniec treści strony -->


<!-- formularz odsyłąjący na "tajną" stronę - umieścić na dowolnej stronie-->
<form action="TU ADRES STRONY CHRONIONEJ HASŁEM" method="post">
	<label>Podaj tajne hasło: <input type="text" name="gorgopass" size="20"></label>
	<input type="submit" value="Uzyskaj dostęp"> 
</form>

