<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Profile Generator</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 40px 16px;
        }

        .container {
            background: #ffffff;
            width: 100%;
            max-width: 540px;
            border-radius: 12px;
            padding: 36px 32px;
            box-shadow: 0 2px 16px rgba(0, 0, 0, 0.08);
        }

        h1 {
            font-size: 22px;
            color: #1a1a1a;
            margin-bottom: 28px;
            text-align: center;
        }

        .form-group {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            align-items: flex-start;
            margin-bottom: 18px;
        }

        label.required {
            font-size: 13px;
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
        }

        label.required::after {
            content: " *";
            color: #e74c3c;
        }

        input[type="text"],
        input[type="number"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 10px 13px;
            border: 1.5px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            color: #1a1a1a;
            background: #fafafa;
            transition: border-color 0.2s;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #4a90e2;
            background: #fff;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        .radio-group,
        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 4px;
        }

        .radio-group label,
        .checkbox-group label {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
            color: #333;
            cursor: pointer;
        }

        input[type="radio"],
        input[type="checkbox"] {
            accent-color: #4a90e2;
            width: 15px;
            height: 15px;
        }

        input[type="file"] {
            width: 100%;
            padding: 9px 12px;
            border: 1.5px dashed #ddd;
            border-radius: 8px;
            font-size: 14px;
            background: #fafafa;
            cursor: pointer;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #4a90e2;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            margin-top: 8px;
            transition: background 0.2s;
        }

        button:hover {
            background: #357abd;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Personal Profile </h1>
        <form action="pofile.php" method="POST" enctype="multipart/form-data">

            <div class="form-group">
                <label class="required">Full Name</label>
                <input type="text" name="full_name" required placeholder="Enter your full name">
            </div>

            <div class="form-group">
                <label class="required">Age</label>
                <input type="number" name="age" required min="1" max="150" placeholder="Enter your age">
            </div>

            <div class="form-group">
                <label class="required">Course / Program</label>
                <input type="text" name="course" required placeholder="e.g., BS Information Technology">
            </div>

            <div class="form-group">
                <label class="required">Email Address</label>
                <input type="email" name="email" required placeholder="your.email@example.com">
            </div>

            <div class="form-group">
                <label class="required">Gender</label>
                <div class="radio-group">
                    <label><input type="radio" name="gender" value="Male" required> Male</label>
                    <label><input type="radio" name="gender" value="Female"> Female</label>
                </div>
            </div>

            <div class="form-group">
                <label class="required">Hobbies (select at least 5)</label>
                <div class="checkbox-group">
                    <label><input type="checkbox" name="hobbies[]" value="Reading"> Reading</label>
                    <label><input type="checkbox" name="hobbies[]" value="Gaming"> Gaming</label>
                    <label><input type="checkbox" name="hobbies[]" value="Sports"> Sports</label>
                    <label><input type="checkbox" name="hobbies[]" value="Music"> Music</label>
                    <label><input type="checkbox" name="hobbies[]" value="Cooking"> Cooking</label>
                    <label><input type="checkbox" name="hobbies[]" value="Traveling"> Traveling</label>
                    <label><input type="checkbox" name="hobbies[]" value="Photography"> Photography</label>
                    <label><input type="checkbox" name="hobbies[]" value="Art"> Art</label>
                    <label><input type="checkbox" name="hobbies[]" value="Coding"> Coding</label>
                    <label><input type="checkbox" name="hobbies[]" value="Movies"> Movies</label>
                </div>
            </div>

            <div class="form-group">
                <label class="required">Short Biography</label>
                <textarea name="biography" required placeholder="Tell us about yourself..."></textarea>
            </div>

            <div class="form-group">
                <label class="required">Profile Image</label>
                <input type="file" name="profile_image" accept="image/*" required>
            </div>

            <button type="submit">Submit</button>
        </form>
    </div>
</body>

</html>