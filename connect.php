<?php
// الاتصال بقاعدة البيانات
$servername = "localhost";
$username   = "root";   // الافتراضي في XAMPP
$password   = "";       // فاضي
$dbname     = "Musicana";

// إنشاء الاتصال
$conn = new mysqli($servername, $username, $password, $dbname);

// فحص الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// الاستعلام باستخدام JOIN
$sql = "
SELECT 
    m.ID_NUM,
    m.FName AS MusicianName,
    m.city,
    i.Iname AS Instrument,
    a.title AS AlbumTitle,
    s.title AS SongTitle,
    s.author AS SongAuthor
FROM musician m
LEFT JOIN instrument i ON m.ID_NUM = i.ID_NUM
LEFT JOIN albums a ON m.ID_NUM = a.ID_NUM
LEFT JOIN songs s ON a.ID_album = s.ID_album;
";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>تفاصيل المكتبة الموسيقية 🎵</h2>";
    echo "<table border='1' cellpadding='8' cellspacing='0'>
            <tr style='background:#ddd;'>
                <th>ID</th>
                <th>Musician</th>
                <th>City</th>
                <th>Instrument</th>
                <th>Album</th>
                <th>Song</th>
                <th>Author</th>
            </tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['ID_NUM']}</td>
                <td>{$row['MusicianName']}</td>
                <td>{$row['city']}</td>
                <td>{$row['Instrument']}</td>
                <td>{$row['AlbumTitle']}</td>
                <td>{$row['SongTitle']}</td>
                <td>{$row['SongAuthor']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "لا توجد بيانات.";
}

$conn->close();
?>
