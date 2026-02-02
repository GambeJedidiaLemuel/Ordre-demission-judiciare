<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ordre de Mission</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            direction: ltr;
            margin: 50px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header img {
            width: 90px;
            height: auto;
        }

        .dual-lang {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .french {
            text-align: left;
             direction: ltr;
            font-size: 14px;
        }

        .title {
            text-align: center;
            margin: 30px 0;
            font-size: 18px;
            border-bottom: 1px dashed #000;
            padding-bottom: 8px;
        }

        .content {
            margin-top: 30px;
            line-height: 1.7;
        }

        .content p {
            margin: 5px 0;
            direction: ltr;
        }

        table {
            width: 100%;
            border: 1px solid black;
            border-collapse: collapse;
            margin-top: 20px;
            direction: ltr;
        }

        td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
            font-size: 13px;
        }

        .place-date {
            margin-top: 30px;
            direction: rtl;
            text-align: left;
        }
    </style>
</head>

<body>

    <div class="header">
        <img src="{{ public_path('images/ff.jpg') }}" alt="Logo Ministère">
    </div>


    <div class="dual-lang">
        <div class="french">
            Royaume du Maroc<br>
            Ministère de la Justice<br>
            ⵜⴰⵎⴰⵣⵉⵖⵜ ⵏ ⵍⴰⵢⴰⵏ ⴰⵎⵓⵔ
        </div>
    </div>


    <div class="title">
        Ordre de Mission {{ $ordre->num_ordre }}
    </div>


    <div class="content">
        <p><strong>Numero de somme :</strong> {{ $ordre->fonctionnaire->numsomme }}</p>
        <p><strong>Nom et Prénom :</strong> {{ $ordre->fonctionnaire->nom }} {{ $ordre->fonctionnaire->prenom }}</p>
        <p><strong>Grade :</strong> {{ $ordre->fonctionnaire->grade }}</p>
        <p><strong>Destination :</strong> {{ $ordre->destination->nom }} - {{ $ordre->destination->ville }}</p>
        <p><strong>Type de Mission :</strong> {{ $ordre->typemission->libelle }}</p>
    </div>


    <table>
        <tr>
            <td>Date de retour</td>
            <td>Date de départ</td>
        </tr>
        <tr>
            <td>{{ \Carbon\Carbon::parse($ordre->date_retour)->format('d-m-Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($ordre->date_depart)->format('d-m-Y') }}</td>
        </tr>
    </table>


    <div class="place-date">
         {{ \Carbon\Carbon::now()->format('d-m-Y') }}
    </div>

</body>

</html>
