<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User | HeartBeat</title>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background: #1a0000;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #fff;
        }

        .register-container {
            background: rgba(0, 0, 0, 0.85);
            width: 600px;
            max-width: 95%;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 25px #ff0000;
        }

        h1 {
            text-align: center;
            color: #ff2e74;
        }

        p {
            text-align: center;
            font-size: 12px;
            color: #ccc;
            margin-bottom: 30px;
        }

        form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        input,
        select {
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #333;
            color: #fff;
        }

        .full-width {
            grid-column: 1 / 3;
        }

        button {
            grid-column: 1 / 3;
            padding: 12px;
            background: #ff1a1a;
            border: none;
            color: #fff;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #ff4d4d;
        }

        .back-link {
            text-align: center;
            margin-top: 15px;
            grid-column: 1 / 3;
        }

        .back-link a {
            color: #ff6600;
            text-decoration: none;
        }

        .alert {
            grid-column: 1 / 3;
            text-align: center;
            padding: 10px;
            background: #0f5132;
            border-radius: 6px;
            color: #00ff9c;
        }

        @media (max-width: 600px) {
            form {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="register-container">

    <h1>Edit User</h1>
    <p>Update user account information</p>

    

    <form action="{{ route('user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <input type="text" name="username" value="{{ old('username', $user->username) }}" placeholder="Username" required>

        <input type="email" name="email" value="{{ old('email', $user->email) }}" placeholder="Email" required>

        <input type="text" name="address" value="{{ old('address', $user->address) }}" placeholder="Address" required>

        <input type="tel" name="mobile" value="{{ old('mobile', $user->mobile) }}" placeholder="Mobile Number" required>

        <input type="date" name="dob" value="{{ old('dob', $user->dob) }}" required>

        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="male" {{ $user->gender == 'male' ? 'selected' : '' }}>Male</option>
            <option value="female" {{ $user->gender == 'female' ? 'selected' : '' }}>Female</option>
            <option value="other" {{ $user->gender == 'other' ? 'selected' : '' }}>Other</option>
        </select>

        <!-- Optional password -->
        <input type="password" name="password" placeholder="New Password (optional)">
        <input type="password" name="password_confirmation" placeholder="Confirm Password">

        <button type="submit">Update User</button>

        <div class="back-link">
            <a href="{{ route('user.index') }}">⬅ Back to User List</a>
        </div>
    </form>
</div>

</body>
</html>
