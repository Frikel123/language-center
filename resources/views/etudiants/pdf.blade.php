<!DOCTYPE html>
<html>

<head>
    <title>Liste des etudiants pour le groupe N:{{ $groupId }}</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        table {
            border-collapse: collapse;
        }

        table td,
        table th {
            border: 1px solid black;
        }

        section {
            display: flex;
            align-items: center;
            justify-content: space-between
        }

        /* h1 {
            text-align: center
        } */
    </style>
</head>


<body>
    <section>
        <h1>LightSchool Academy</h1>
        <p>Le: {{ $date }}</p>
    </section>
    <p>
        La liste :
    <p>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Tel </th>
            <th>Date d'inscription </th>
        </tr>
        @foreach ($etudiants as $etudiant)
            <tr>
                <td>{{ $etudiant->id }}</td>
                <td>{{ $etudiant->name }}</td>
                <td>{{ $etudiant->email }}</td>
                <td>{{ $etudiant->tel }}</td>
                <td>{{ $etudiant->date_ins }}</td>
            </tr>
        @endforeach
    </table>

</body>

</html>
