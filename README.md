## Projektowanie_aplikacji_internetowych  
# Opis  
Celem projektu jest stworzenie portalu gier, w którym można kupować gry, komentować je oraz przeglądać. Strona ma umożliwiać proste poruszanie się i wykonywanie podstawowych działań zależnych od poziomu dostępu użytkownika, takich jak gość, użytkownik zalogowany, moderator czy administrator. Portal definiuje zestaw funkcjonalności dla każdej roli: gość może jedynie przeglądać gry i rejestrować konto; użytkownik zalogowany, moderator i administrator mogą składać zamówienia, dodawać gry do koszyka, komentować, dodawać je do ulubionych oraz edytować swoje dane; moderator dodatkowo moderuje komentarze przypisane do kategorii gier oraz zarządza zamówieniami innych użytkowników; administrator zarządza użytkownikami, grami, galerią zdjęć, slajderem oraz posiada pełną kontrolę nad komentarzami.  
# Użyte technologie.
- PHP 8.2.12
- MySQL Ver 15.1 Distrib 10.4.32-MariaDB
- Java Script ECMAScript 2025
- Bootstrap 5.3.3
# Instrukcja uruchomienia:  
1. Pobierz i zainstaluj xampp control panel.    
2. Podczas instalacji wybierz minimum moduł Apache i MySQL.   
3. Po instalacji sklonuj repo do miejsca zainstalowania xampp, zazwyczaj na dysku C: (jeśli na systemie rodziny Windows) do foldera xammp/htdocs/Projektowanie_aplikacji_internetowych-1.   
4. Uruchom aplikację XAMPP control panel i uruchom moduły Apache oraz MySQL.    
5. Utwórz bazę danych o nazwie portal_gry, dodając nową bazę danych poprzez panel administracyjny phpMyadmin.
6. Jeśli nie wiesz jak dokumentacja jest dostępna pod linkiem http://localhost/phpmyadmin/doc/html/index.html.    
7. Wybierz nowo utworzoną bazę i przejdź do zakładki import.    
8. Wybierz plik portal_gry.sql dostępny w repo i zaimportuj go. WAŻNE kodowanie znaków ustaw na utf-8 a format na SQL.    
9. Po zaimportowaniu przejdź na główną stronę http://localhost/Projektowanie_aplikacji_internetowych-1/.  
10. Możesz zacząć korzystać z portalu gier!!!   

# Użytkownicy  
  
Login:admin  
Hasło:haslo123  
  
Login:moderator  
Hasło:haslo123  
  
Login:JanKowalski  
Hasło:haslo123  


# Diagram dpu  
![DPU](diagrams/dpu_2.jpg)  

# Diagram bazy danych  
![DPU](diagrams/Diagram_bazy_danych.png)  

