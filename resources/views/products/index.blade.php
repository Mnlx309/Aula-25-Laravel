<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <style>
            body{
            font-family: sans serif;
            text-align: center;
            margin-top: 50px;
        }
            h1{
                color: #4CAF50;
            }
            ul{
                list-style-type: none;
                padding: 0
            }
            li{
                background: #f0f0f0;
                margin-bottom: 10px;
                padding: 10px;
                border radius: 5px;
            }
        </style>
</head>

<body>
    <h1> <strong>Nossos Produtos</strong></h1>
    <ul>
        @foreach ($produtos as $produto)
            <li>
                ID: {{ $produto->id}} <br>
                ID: {{ $produto->Name}} <br>
                ID: {{ $produto->Price}} <br>
            </li>
            @endforeach
    </ul>
</body>
</html>