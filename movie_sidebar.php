<div class="listview_1_of_3 images_1_of_3">
    <h2 style="color:#555;">Films in Theaters</h2>

    <!-- Films Container -->
    <div class="films-container" style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: space-between;">
        <?php
        // Fetch movies that are currently in theaters
        $qry2 = mysqli_query($con, "SELECT * FROM tbl_movie WHERE status='0' ORDER BY rand() LIMIT 5");

        // Check if the query executed successfully
        if ($qry2) {
            while ($m = mysqli_fetch_array($qry2)) {
        ?>
        <div class="film-box" style="border: 1px solid #ddd; padding: 20px; box-sizing: border-box; border-radius: 8px; background-color: #f9f9f9; display: flex; align-items: flex-start; gap: 25px; width: 100%; max-width: 400px; margin-bottom: 20px; overflow: hidden;">
            <!-- Movie Poster (on the left side) -->
            <div class="film-image" style="flex-shrink: 0; width: 180px; height: auto; position: relative;">
                <a href="about.php?id=<?php echo $m['movie_id']; ?>">
                    <img src="<?php echo $m['image']; ?>" alt="Poster of <?php echo $m['movie_name']; ?>" style="width: 100%; height: auto; object-fit: cover; border-radius: 8px;">
                </a>
            </div>

            <!-- Film Details (on the right side) -->
            <div class="film-details" style="flex-grow: 1; text-align: left;">
                <a href="about.php?id=<?php echo $m['movie_id']; ?>" style="font-size: 20px; color: #333; text-decoration: none; font-weight: bold; display: block; margin-bottom: 10px;"><?php echo $m['movie_name']; ?></a>
                <span class="data" style="font-size: 16px; color: #555; display: block; margin-bottom: 8px;">Release Date: <?php echo $m['release_date']; ?></span>
                <span class="data" style="font-size: 16px; color: #555; display: block; margin-bottom: 8px;">Cast: <?php echo $m['cast']; ?></span>
                <span class="data" style="font-size: 16px; color: #555; text-align: justify; display: block; margin-top: 10px;"><?php echo $m['desc']; ?></span>
            </div>
        </div>
        <?php
            }
        } else {
            // If the query failed, display an error message
            echo "Error fetching films: " . mysqli_error($con);
        }
        ?>
    </div>
</div>

