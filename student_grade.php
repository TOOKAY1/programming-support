<?php 
include "partial/header.php";
include "scripts/score.php";
function Grade_from_score($score) {
    if ($score >= 70) {
        return 'A';
    } elseif ($score >= 60) {
        return 'B';
    } elseif ($score >= 50) {
        return 'C';
    
    } else {
        return 'fail';
    }
}



?>
<!-- Content will go here --> 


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

     <?php 
      $score = $student['score'];
      $grade = Grade_from_score($score);
      ?>
  
    <tr class="bg-white border-b border-blue-500">
      <td class="py-2 px-4"><?= $student['name']; ?></td>
      <td class="py-2 px-4"><?=  $student['score']; ?></td>
      <td class="py-2 px-4"> <?=  $grade ?> </td>
     
      
    </tr>
    <?php endforeach; ?>
   

  </tbody>
</table>
<?php include "partial/footer.php"; ?> 