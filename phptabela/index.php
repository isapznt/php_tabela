<?php
$servername ="localhost";
$username = "root";
$password = "Senai@118";
$dbname = "php_tabela"; 
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

//2. 
$sql = "CREATE TABLE IF NOT EXISTS Musicas (
id INT AUTO_INCREMENT PRIMARY KEY, titulo VARCHAR(225) NOT NULL, artista VARCHAR (225)NOT NULL, genero VARCHAR (225)
)";

$conn->query($sql);

//3. 
if ($_SERVER["REQUEST_METHOD"]!= "POST"){
    echo'
    <h2>Músicas do seu ano! </h2>
    <form method= "POST" style="background:#f4f4f4;
    padding:15px;
    border-radius:10px;
    width:350px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap:wrap;
    "
    
    <label>Digite sua música mais ouvida:</label><br>
    <input type="text" name="titulo" required style="width:100%;padding:5px;"><br><br> 

    <label>Artista:</label><br>
        <input type="text" name="artista" required style="width:100%;padding:5px;"><br><br>

        <label>Gênero:</label><br>
        <input type="text" name="genero" style="width:100%;padding:5px;"><br><br>

        <input type="submit" value="Salvar" 
               style="background:#4CAF50;color:white;padding:10px 20px;border:none;border-radius:5px;cursor:pointer;">
    </form>
    <hr>
    ';
}    

//4. Receber dados e inserir na tabela
if ($_SERVER["REQUEST_METHOD"]=="POST"){
    $titulo = $_POST["titulo"];
    $artista = $_POST["artista"];
    $genero = $_POST["genero"];
   

 if (empty($titulo) || empty($artista)) {
        echo "Preencha o título e o artista.<br>";
    } else {
        $sqlInsert = "INSERT INTO Musicas (titulo, artista, genero) VALUES ('$titulo', '$artista', '$genero')";
        if ($conn->query($sqlInsert) === TRUE) {
            echo "<p style='color:green;'> Música inserida com sucesso!</p>";

            // Mostrar última música inserida
            $ultimo_id = $conn->insert_id;
            $sqlSelect = "SELECT * FROM Musicas WHERE id = $ultimo_id";
            $resultado = $conn->query($sqlSelect);
            $musica = $resultado->fetch_assoc();

            echo "<b>Última música cadastrada:</b><br>";
            echo " <b>".$musica['titulo']."</b> - ".$musica['artista']." <br><br>";
        } else {
            echo "Erro ao inserir: " . $conn->error . "<br>";
        }
    }
}  

// 5. Listar todas as músicas
echo "<h3> Todas as Músicas Cadastradas</h3>";
$sqlAll = "SELECT * FROM Musicas";
$result = $conn->query($sqlAll);

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='6' style='border-collapse:collapse;'>
            <tr style='background:#ddd;'>
                <th>ID</th><th>Título</th><th>Artista</th><th>Gênero</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["id"]."</td>
                <td>".$row["titulo"]."</td>
                <td>".$row["artista"]."</td>
                <td>".$row["genero"]."</td>
            </tr>";
    }
    echo "</table>";
} else {
    echo "Nenhuma música cadastrada.<br>";
}



// 7. Contar total de músicas
$sqlCount = "SELECT COUNT(*) AS total FROM Musicas";
$resCount = $conn->query($sqlCount);
$linhaCount = $resCount->fetch_assoc();
echo "<br><b>Total de músicas cadastradas:</b> " . $linhaCount['total'] . "<br>";

// 8. Fechar conexão
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Músicas do seu ano!</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #c1f0ffff;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        margin: 0;
    }

    h1 {
        text-align: center;
    }

    .container {
        background-color: #ffffffff;
        padding: 20px 40px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        text-align: center;
        width: 400px;
    }

    input[type="text"] {
        width: 90%;
        padding: 8px;
        margin-bottom: 10px;
    }

    button, input[type="submit"] {
        background-color: #4CAF50;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        cursor: pointer;
    }

    table {
        border-collapse: collapse;
        margin-top: 20px;
         background-color: #ffffffff;
    }

    table, th, td {
        border: 1px solid black;
        padding: 8px 12px;
    }

    .tabela {
        margin-top: 30px;
        text-align: center;
    }
</style>

</html>

