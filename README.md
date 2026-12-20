# GameZone – Evidența jocurilor video

GameZone este o aplicație web pentru evidența și gestionarea jocurilor video, realizată cu PHP, MySQL, HTML, CSS și Bootstrap.

## Funcționalități

- Înregistrare și autentificare utilizatori.
- Deconectare.
- Sistem de roluri și permisiuni.
- Adăugare, editare și ștergere jocuri.
- Căutare după titlul jocului.
- Filtrare după gen.
- Vizualizarea bibliotecii de jocuri.

## Roluri și permisiuni

- **Administrator:** poate adăuga, edita și șterge jocuri.
- **Editor:** poate adăuga și edita jocuri.
- **Utilizator:** poate vizualiza și căuta jocuri.

## Tehnologii utilizate

- PHP
- MySQL
- HTML5
- CSS3
- Bootstrap 5

## Instalare locală

1. Instalați XAMPP și porniți Apache.
2. Descărcați repository-ul și extrageți arhiva.
3. În interiorul proiectului găsiți folderul `GameZone-GitHub`.
4. Copiați acest folder în `C:\xampp\htdocs`.
5. Redenumiți folderul copiat în `proiect`.

   Structura trebuie să fie:
   `C:\xampp\htdocs\proiect\`

6. Deschideți phpMyAdmin și creați baza de date `evidenta_jocuri`.
7. Importați fișierul `baza_de_date.sql`.
8. Intrați în folderul `config`.
9. Copiați `database.example.php` și redenumiți copia în `database.php`.
10. Completați datele locale de conectare la MySQL în `database.php`.
11. Accesați aplicația în browser:

   `http://localhost/proiect/`

## Configurarea bazei de date

Fișierul `config/database.php` conține datele locale de conectare la baza de date și nu este inclus în repository.

Pentru configurare se utilizează fișierul exemplu `config/database.example.php`.

## Autor

Proiect realizat pentru disciplina Baze de Date.
