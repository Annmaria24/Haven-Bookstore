<?php
if (isset($_POST['inputVal'])) {
  $inputVal = $_POST['inputVal'];

  // Filter book titles based on user input
  $filteredTitles = array_filter($book_titles, function($title) use ($inputVal) {
    return stripos($title, $inputVal) !== false;
  });

  // Output matching book titles as dropdown items
  foreach ($filteredTitles as $title) {
    echo "<div class='autocomplete-item'>$title</div>";
  }
}
?>
