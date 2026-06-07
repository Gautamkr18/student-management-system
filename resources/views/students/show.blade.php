<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Student Details</h2>

    <table class="table table-bordered">

        <tr>
            <th>Name</th>
            <td>{{ $student->name }}</td>
        </tr>

        <tr>
            <th>Email</th>
            <td>{{ $student->email }}</td>
        </tr>

        <tr>
            <th>Course</th>
            <td>{{ $student->course }}</td>
        </tr>

        <tr>
            <th>Phone Number</th>
            <td>{{ $student->phone_number }}</td>
        </tr>

        <tr>
            <th>Section</th>
            <td>{{ $student->section }}</td>
        </tr>

    </table>

    <a href="/students" class="btn btn-secondary">
        Back
    </a>

</div>

</body>
</html>