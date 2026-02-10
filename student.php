<?php 
include "partial/header.php";
include "partial/score.php";



?>
<!-- Content will go here --> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kerala User Listing Table</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-center mb-8"> User Listing</h1>

        <!-- Search and Add User (Static) -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-6">
            <div class="w-full md:w-1/3 mb-4 md:mb-0">
                <input type="text" placeholder="Search users..." class="w-full px-4 py-2 rounded-md border border-gray-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <a href="https://abhirajk.vercel.app/" target="blank">
                 <button class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition duration-300">
                Add New User
            </button>
            </a>
           
        </div>

        <!-- User Table -->
        <table class="w-full border-collapse border border-blue-500 max-w-xl mt-16 mx-auto">
  <thead>
    <tr class="bg-blue-500 text-white">
      <th class="py-2 px-4 text-left">Name</th>
      <th class="py-2 px-4 text-left">score</th>
      <th class="py-2 px-4 text-left">grade</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($students as $student): ?>
    <tr class="bg-white border-b border-blue-500">
      <td class="py-2 px-4"><?php echo $student['name']; ?></td>
      <td class="py-2 px-4"><?php echo $student['score']; ?></td>
      <td class="py-2 px-4"> grade </td>
     
      
    </tr>
    <?php endforeach; ?>
   

  </tbody>
</table>
<?php include "partial/footer.php"; ?> 