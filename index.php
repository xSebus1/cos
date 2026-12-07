<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZGŁOSZENIA</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Zgłoszenia Wydarzeń</h1>
    </header>

    <main>
        <section class="blok-lewy">
            <h2>Personel</h2>

            <form action="index.php" method="POST">
                <label><input type="radio" name="personelval" value="policjant" checked>Policjant</label>
                <label><input type="radio" name="personelval" value="ratownik">Ratownik</label>
                <button name="personel">Pokaż</button>
            </form>

            <?php
                if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['personel'])) {

                    
                    echo "<h3>Wybrano opcje: " .$_POST['personelval']. "</h3>";

                    $conn = mysqli_connect("localhost", "root", "", "zgloszenia");
                    $personelval = $_POST['personelval'];
                    $sql = "SELECT * FROM `personel` WHERE status = '$personelval'";
                    $result = mysqli_query($conn, $sql);
                    echo "
                    <table>
                        <tr>
                            <th>Id</th>
                            <th>Imię</th>
                            <th>Nazwisko</th>
                        </tr>";
        
        
                    while ($row = mysqli_fetch_assoc($result)){
                        $imie = $row['imie'];
                        $nazwisko = $row['nazwisko'];
                        $id = $row['id'];
                        echo "<tr>
                                <td>$id</td>
                                <td>$imie</td>
                                <td>$nazwisko</td>
                            </tr>";
                    }
                    echo "</table>";
                    }                        
        
            ?>

            <?php
                if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['zgloszenie'])) {

                    $conn = mysqli_connect("localhost", "root", "", "zgloszenia");
                    $id = $_POST['id'];
                    $sql = "INSERT INTO rejestr (`data`, `id_personel`, `id_pojazd`) VALUES (CURRENT_DATE, $id, 14)";
                    $result = mysqli_query($conn, $sql);
                }                        
        
            ?>
        </section>

        <section class="blok-prawy">
            <h2>Nowe zgłoszenie</h2>

            <?php
                    $conn = mysqli_connect("localhost", "root", "", "zgloszenia");
                    $sql = "SELECT `id`, `nazwisko` FROM `personel` WHERE `id` NOT IN (SELECT `id_personel` FROM `rejestr`)";
                    $result = mysqli_query($conn, $sql);

                    echo "<ol>";

                    while ($row = mysqli_fetch_assoc($result)){
                        $nazwisko = $row['nazwisko'];
                        $id = $row['id'];
                        echo "<ul>$id $nazwisko</ul>";
                    }

                    echo "</ol>";

            ?>

            <form action="index.php" method="POST">
                <label>Wybierz id osoby z listy: <input type="number" name="id"></label>
                <button name="zgloszenie">Dodaj zgłoszenie</button>
            </form>
        </section>
    </main>

    <footer>
        <p>Stronę wykonał: 000000000000</p>
    </footer>
</body>
</html>
