<?php
  require_once "koneksi.php";
  $sql = "SELECT * FROM tb_mahasiswa";
  $result = mysqli_query($con, $sql);
?>
<html>
 <head>
  <style>
    table, th, td {
      border: 1px solid black;
      border-collapse: collapse;
      padding: 10px;
    }
  </style>
  <title>Daftar Mahasiswa</title>
 </head>	
 <body>
  <table border="1">
   <tr>
    <th>NIM</th> 
    <th>Nama</th> 
    <th>Tempat Lahir</th> 
    <th>Tanggal Lahir</th> 
    <th>Fakultas</th>
    <th>Jurusan</th>
    <th>IPK</th>
   </tr>
   <?php while ($data = mysqli_fetch_row($result)): ?>
    <tr>
    	<td><?php echo $data[1]; ?></td>
    	<td><?php echo $data[2]; ?></td>
    	<td><?php echo $data[3]; ?></td>    	
      <td><?php echo $data[4]; ?></td>   
      <td><?php echo $data[5]; ?></td>   
      <td><?php echo $data[6]; ?></td>
      <td><?php echo $data[7]; ?></td>   
     </tr>	
    <?php endwhile; ?>
   </table>
  </body>
 </html>

<?php
  // Membebaskan sumber daya hasil query
  mysqli_free_result($result); 
  // Menutup koneksi dengan menggunakan fungsi umum
  db_disconnect($con);
?>
