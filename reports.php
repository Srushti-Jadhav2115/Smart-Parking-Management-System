<?php
// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "parking_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Fetch combined vehicle data (entries + exits)
$sql = "
SELECT 
  ve.license_plate,
  COALESCE(u.first_name, '-') AS first_name,
  COALESCE(u.last_name, '-') AS last_name,
  ve.entry_time,
  ve.exit_time,
  CASE 
    WHEN ve.exit_time IS NOT NULL 
    THEN TIMESTAMPDIFF(MINUTE, ve.entry_time, ve.exit_time)
    ELSE NULL
  END AS duration_minutes
FROM vehicle_entries ve
LEFT JOIN users u ON ve.user_id = u.id
ORDER BY ve.entry_time DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Reports - ParkSys</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

    * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }

    body, html {
      height:100%;
      background:linear-gradient(135deg,#e9f5ff,#ffffff);
      color:#333;
      overflow-x:hidden;
    }

    body::before {
      content:"";
      position:fixed; top:0; left:0;
      width:200%; height:200%;
      background:url('https://www.transparenttextures.com/patterns/cubes.png');
      opacity:0.12; animation:moveBg 20s linear infinite; z-index:-1;
    }

    @keyframes moveBg {
      from{transform:translate(0,0);}
      to{transform:translate(-200px,-200px);}
    }

    .container { display:flex; min-height:100vh; flex-direction:row; }

    /* === Sidebar (Navy Blue Theme) === */
    nav.sidebar {
      width:250px; 
      background:linear-gradient(180deg,#002855 0%,#004080 100%);
      border-right:1px solid #002244; 
      box-shadow:2px 0 25px rgba(0,0,0,0.2);
      display:flex; flex-direction:column; padding:30px 20px;
      backdrop-filter:blur(10px);
      position:relative; overflow:hidden;
    }

    nav.sidebar::after {
      content:"";
      position:absolute;
      top:0; left:-100%;
      width:200%; height:100%;
      background:linear-gradient(120deg, rgba(255,255,255,0.1) 0%, rgba(0,150,255,0.15) 50%, transparent 100%);
      animation:sidebarGlow 8s linear infinite;
      pointer-events:none;
    }

    @keyframes sidebarGlow {
      from{transform:translateX(-50%);}
      to{transform:translateX(50%);}
    }

    nav.sidebar h2 {
      color:#ffffff; margin-bottom:40px; text-align:center; font-weight:700; font-size:1.9rem; letter-spacing:1px; position:relative;
    }
    nav.sidebar h2::after {
      content:""; display:block; margin:10px auto 0; width:50px; height:3px; background:linear-gradient(90deg,#00b3ff,#0077ff); border-radius:10px;
    }

    nav.sidebar a {
      color:#b8d0f0; text-decoration:none; padding:14px 18px; border-radius:12px;
      margin-bottom:10px; font-size:1.05rem; display:flex; align-items:center; gap:12px; transition:all 0.3s ease; position:relative; overflow:hidden;
    }
    nav.sidebar a svg { width:22px; height:22px; fill:currentColor; transition: transform 0.3s ease; }
    nav.sidebar a:hover, nav.sidebar a.active {
      background:linear-gradient(90deg,#004d99,#0073e6);
      color:#fff; transform:translateX(5px);
      box-shadow:0 3px 15px rgba(0,123,255,0.3);
    }
    nav.sidebar a:hover svg { transform:rotate(10deg) scale(1.1); }
    nav.sidebar a.active::before {
      content:""; position:absolute; left:0; top:0; width:6px; height:100%; background:#00b3ff; border-radius:0 5px 5px 0;
    }

    /* === Main Content === */
    main.content {
      flex:1;
      background:url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTkEJyFdx0V1Zjyn37P_T5Gbb-ZuWPRWs4AHQ&s') no-repeat center center/cover;
      position:relative; display:flex; flex-direction:column;
    }
    main.content::before {
      content:""; position:absolute; top:0; left:0; width:100%; height:100%;
      background:rgba(255,255,255,0.65); backdrop-filter:blur(4px); z-index:0;
    }

    /* === Top Bar === */
    .topbar {
      width:100%; background:linear-gradient(90deg,#002855,#004d99);
      color:white; display:flex; justify-content:space-between; align-items:center;
      padding:18px 40px; box-shadow:0 4px 15px rgba(0,0,50,0.3); position:relative; z-index:2;
    }
    .topbar h1 {
      font-size:1.8rem; letter-spacing:1px; text-transform:uppercase; font-weight:700;
      color:#fff; text-shadow:0 0 10px rgba(100,170,255,0.6);
    }
    .topbar img {
      width:60px; height:60px; border-radius:10px; object-fit:contain;
      box-shadow:0 0 12px rgba(0,123,255,0.4);
    }
    .topbar::after {
      content:""; position:absolute; bottom:0; left:0; width:100%; height:3px;
      background:linear-gradient(90deg,#00b3ff,#0077ff); box-shadow:0 0 10px rgba(0,183,255,0.6);
    }

    /* === Reports Table === */
    .reports-wrapper { flex:1; display:flex; flex-direction:column; align-items:center; justify-content:flex-start; padding:40px; position:relative; z-index:1; }
    section.report-box {
      background:rgba(255,255,255,0.9); width:90%; max-width:1100px;
      border-radius:18px; padding:30px 40px; box-shadow:0 6px 25px rgba(0,0,0,0.15); transition:all 0.3s ease; backdrop-filter:blur(10px);
    }
    section.report-box:hover { transform:translateY(-5px); box-shadow:0 8px 35px rgba(0,0,100,0.3); }
    section.report-box h2 { color:#002855; font-size:1.5rem; margin-bottom:20px; font-weight:700; border-left:5px solid #0077ff; padding-left:10px; }

    table {
      width:100%; border-collapse:collapse; margin-top:10px; font-size:0.95rem;
      background:rgba(255,255,255,0.95); border-radius:12px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.1);
    }
    th, td { padding:14px 12px; border-bottom:1px solid #ddd; text-align:left; }
    th { background:linear-gradient(90deg,#004d99,#0073e6); color:#fff; font-weight:600; }
    tr:hover { background:#f0f8ff; }
    td { color:#002244; }
    tr:last-child td { border-bottom:none; }
    td[colspan] { text-align:center; font-style:italic; color:#777; }
  </style>
</head>
<body>
  <div class="container">
    <nav class="sidebar">
      <h2>ParkSys</h2>
      <a href="index.html">
        <svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm10 8h8v-6h-8v6zm0-8h8V3h-8v10zm-10 8h8v-6H3v6z"/></svg>
        <span>Home</span>
      </a>
      <a href="parking-lot.html">
        <svg viewBox="0 0 24 24"><path d="M6 2v20h12V2H6zm10 18H8v-4h8v4z"/></svg>
        <span>About Us</span>
      </a>
      <a href="entry.html">
        <svg viewBox="0 0 24 24"><path d="M3 12h2v8H3v-8zm4 0h14v2H7v-2z"/></svg>
        <span>Vehicle Entry</span>
      </a>
      <a href="exit.html">
        <svg viewBox="0 0 24 24"><path d="M16 2v4h-2V4h-4v2h-2V2h8zM3 13h18v6H3v-6z"/></svg>
        <span>Vehicle Exit</span>
      </a>
      <a href="reports.php" class="active">
        <svg viewBox="0 0 24 24"><path d="M4 6h16v2H4zM4 10h10v2H4zM4 14h16v2H4z"/></svg>
        <span>Reports</span>
      </a>
    </nav>

    <main class="content">
      <div class="topbar">
        <h1>Reports</h1>
        <img src="https://media.istockphoto.com/id/1083622428/vector/car-parking-icon.jpg?s=612x612&w=0&k=20&c=Z6VydNYDHrBq6gujhSuC6eIaCXQn_eMHNBFf8Co0ul4=" alt="Parking Logo">
      </div>

      <div class="reports-wrapper">
        <section class="report-box">
          <h2>Vehicle Reports</h2>
          <table>
            <thead>
              <tr>
                <th>License Plate</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Entry Time</th>
                <th>Exit Time</th>
                <th>Parking Duration</th>
              </tr>
            </thead>
            <tbody>
              <?php if($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                  $exit_time = $row['exit_time'] ?? 'Active';
                  if ($exit_time === null || $exit_time === '') $exit_time = 'Active';

                  if ($row['duration_minutes'] !== null) {
                    $hours = floor($row['duration_minutes']/60);
                    $minutes = $row['duration_minutes'] % 60;
                    $duration = $hours . "h " . $minutes . "m";
                  } else {
                    $duration = 'N/A';
                  }
              ?>
                <tr>
                  <td><?= $row['license_plate'] ?></td>
                  <td><?= $row['first_name'] ?></td>
                  <td><?= $row['last_name'] ?></td>
                  <td><?= $row['entry_time'] ?></td>
                  <td><?= $exit_time ?></td>
                  <td><?= $duration ?></td>
                </tr>
              <?php } } else { ?>
                <tr><td colspan="6">No vehicle records found</td></tr>
              <?php } ?>
            </tbody>
          </table>
        </section>
      </div>
    </main>
  </div>
</body>
</html>

<?php $conn->close(); ?>
