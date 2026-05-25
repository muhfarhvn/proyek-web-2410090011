<?php 
  require_once "koneksi.php";	
  $act = $_GET['act'];
  
  if($act == "tambah") {
    $sql = "INSERT INTO tb_mahasiswa 
              (nim, txt_nama, txt_tempatlahir, txt_tanggallahir, txt_fakultas, txt_jurusan, txt_ipk) 
	          VALUES 
		          ('$_POST[nim]', '$_POST[txt_nama]', '$_POST[txt_tempatlahir]',
               '$_POST[txt_tanggallahir]', '$_POST[txt_fakultas]',
               '$_POST[txt_jurusan]', '$_POST[txt_ipk]')";	 					
    
    mysqli_query($con, $sql); 

    // Menutup koneksi
    db_disconnect($con);
  } 

  if($act == "update") {
    $sql = "UPDATE tb_mahasiswa SET							 	        
            txt_nama = '$_POST[txt_nama]',
            txt_tempatlahir 	  = '$_POST[txt_tempatlahir]',
            txt_tanggallahir 	  = '$_POST[txt_tanggallahir]',
            txt_fakultas 	  = '$_POST[txt_fakultas]',
            txt_jurusan 	  = '$_POST[txt_jurusan]',
            txt_ipk 	  = '$_POST[txt_ipk]' 				  	
            WHERE id_mahasiswa = '$_POST[idn]'"; 
				
    mysqli_query($con, $sql);

	  // Menutup koneksi
	  db_disconnect($con);
  }
  if($act == "hapus") {
    $sql = "DELETE FROM tb_mahasiswa WHERE id_mahasiswa = $_GET[idm]";
    mysqli_query($con, $sql);

    // Menutup koneksi
    db_disconnect($con);
  }
  header('location:tampil_data_mahasiswa2.php'); 
?>