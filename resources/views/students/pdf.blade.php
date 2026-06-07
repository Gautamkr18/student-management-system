<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
    <style>
        table{
            width:100%;
            border-collapse:collapse;
        }

        table, th, td{
            border:1px solid black;
        }

        th, td{
            padding:8px;
            text-align:left;
        }
    </style>
</head>
<body>

<h2>Student List</h2>

<table>
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Phone</th>
        <th>Section</th>
    </tr>

    @foreach($students as $student)
    <tr>
        <td>{{ $student->name }}</td>
        <td>{{ $student->email }}</td>
        <td>{{ $student->course }}</td>
        <td>{{ $student->phone_number }}</td>
        <td>{{ $student->section }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>