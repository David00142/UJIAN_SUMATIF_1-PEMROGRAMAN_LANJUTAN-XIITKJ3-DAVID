<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $student['nama'] }}</title>
    <style>
        .card {
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .profile {
            width: 100px;
            height: 100px;
            border-radius: 90%;
            margin-bottom: 10px;
        }

        .btn {
            margin: 5px;
            padding: 10px 15px;
            background-color: #ccc;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        
        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            padding: 8px 15px;
            background-color: #f0f0f0;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <button class="back-btn" onclick="window.history.back()">Back</button>
    
    <div class="card">
        <img src="{{ asset($student['foto']) }}" alt="Foto Siswa" class="profile">
        <p>{{ '@' . $student['username'] }}(bebas)</p>
        <h2>{{ $student['nama'] }}</h2>
        <p>{{ $student['kelas'] }} | {{ $student['hobi'] }}</p>
        <p>{{ $student['deskripsi'] }}</p>
        <button class="btn">Edit Profile</button>
        <button class="btn">Delete Account</button>
    </div>
</body>
</html>