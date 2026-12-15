<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Workshop #HTML - FORM</title>
    <link rel="stylesheet" href="{{ asset('mycss.css') }}">
</head>
<body>

    <h1>Workshop #HTML - FORM</h1>

    <form action="#" method="get">
        <table>
            <tr>
                <td>ชื่อ</td>
                <td><input type="text" name="name"></td>
            </tr>

            <tr>
                <td>สกุล</td>
                <td><input type="text" name="surname"></td>
            </tr>

            <tr>
                <td>วัน/เดือน/ปีเกิด</td>
                <td><input type="date" name="birthday"></td>
            </tr>

            <tr>
                <td>อายุ</td>
                <td><input type="number" name="age"></td>
            </tr>

            <tr>
                <td>เพศ</td>
                <td>
                    <input type="radio" name="gender" value="male">ชาย
                    <input type="radio" name="gender" value="female">หญิง
                </td>
            </tr>

            <tr>
                <td>รูป</td>
                <td><input type="file" name="photo"></td>
            </tr>

            <tr>
                <td>ที่อยู่</td>
                <td><textarea name="address" rows="5"></textarea></td>
            </tr>

            <tr>
                <td>สีที่ชอบ</td>
                <td>
                    <select name="color">
                        <option>สีแดง</option>
                        <option>สีเขียว</option>
                        <option>สีฟ้า</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td>แนวเพลงที่ชอบ</td>
                <td>
                    <input type="radio" name="music" value="life">เพื่อชีวิต
                    <input type="radio" name="music" value="country">ลูกทุ่ง
                    <input type="radio" name="music" value="other">อื่นๆ
                </td>
            </tr>
        </table>

        <br>

        <input type="checkbox" name="accept"> ยินยอมให้เก็บข้อมูล

        <br><br><br>

        <input type="reset" value="Reset">
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <input type="submit" value="Submit">

    </form>

</body>
</html>  