<?php
// portfolio.php
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfólio - Paulo Miguel</title>

    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body{
            background: #0f0f0f;
            color: white;
        }

        header{
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            text-align: center;
            background: linear-gradient(135deg, #111, #1e1e1e);
        }

        header h1{
            font-size: 55px;
            color: #00ffae;
        }

        header p{
            margin-top: 10px;
            font-size: 20px;
            color: #ccc;
        }

        .btn{
            margin-top: 25px;
            padding: 12px 30px;
            border: none;
            background: #00ffae;
            color: black;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover{
            transform: scale(1.05);
        }

        section{
            padding: 80px 10%;
        }

        .title{
            font-size: 35px;
            margin-bottom: 30px;
            color: #00ffae;
        }

        .card{
            background: #1a1a1a;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .card:hover{
            transform: translateY(-5px);
            border: 1px solid #00ffae;
        }

        .skills{
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .skill{
            background: #00ffae;
            color: black;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: bold;
        }

        footer{
            text-align: center;
            padding: 30px;
            background: #111;
            color: #aaa;
        }

        a{
            color: #00ffae;
            text-decoration: none;
        }

    </style>
</head>
<body>

<header>
    <h1>Paulo Miguel Ramos Domingos</h1>
    <p>Programador & Estudante de TI</p>

    <a href="#contato">
        <button class="btn">Entrar em Contato</button>
    </a>
</header>

<section>
    <h2 class="title">Sobre Mim</h2>

    <div class="card">
        <p>
            Sou estudante da 12ª classe no Instituto Politécnico Industrial de Luanda (IPIL).
            Tenho experiência em desenvolvimento web e gosto de trabalhar em equipe.
            Atualmente domino tecnologias como Python, PHP, JavaScript, HTML, CSS, C# e MySQL.
        </p>
    </div>
</section>

<section>
    <h2 class="title">Informações Acadêmicas</h2>

    <div class="card">
        <p><strong>Instituição:</strong> Instituto Politécnico Industrial de Luanda (IPIL)</p>
        <p><strong>Classe:</strong> 12ª Classe</p>
        <p><strong>Número:</strong> 23</p>
        <p><strong>Turma:</strong> II12B</p>
        <p><strong>Sala:</strong> 64</p>
        <p><strong>Idade:</strong> 18 anos</p>
    </div>
</section>

<section>
    <h2 class="title">Skills</h2>

    <div class="skills">
        <div class="skill">Python</div>
        <div class="skill">HTML</div>
        <div class="skill">CSS</div>
        <div class="skill">JavaScript</div>
        <div class="skill">PHP</div>
        <div class="skill">C#</div>
        <div class="skill">MySQL</div>
        <div class="skill">Trabalho em Equipe</div>
    </div>
</section>

<section id="contato">
    <h2 class="title">Contato</h2>

    <div class="card">
        <p><strong>Telefone:</strong> 931544924</p>
        <p><strong>Email:</strong> paulodomingos1914@gmail.com</p>
    </div>
</section>

<footer>
    <p>© 2026 - Portfólio de Paulo Miguel</p>
</footer>

</body>
</html>