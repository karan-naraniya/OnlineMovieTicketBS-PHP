<?php include('header.php'); ?>
<head>
	<style>
		/* Media query for tablets (screens smaller than 768px) */
@media (max-width: 768px) {
    .movies-grid {
        grid-template-columns: repeat(2, 1fr); /* 2 items per row */
    }
}

/* Media query for mobile (screens smaller than 480px) */
@media (max-width: 480px) {
    .movies-grid {
        grid-template-columns: 1fr; /* 1 item per row */
    }
}
.movie-box:hover {
    transform: scale(1.05); /* Slight zoom effect */
    background-color: #f1f1f1; /* Lighter background on hover */
}

	</style>
</head>

</div>
<div class="content">
    <div class="wrap">
        <div class="content-top">
            <center>
                <h1 style="color:#555;">(NOW SHOWING)</h1>
            </center>

            <!-- Movie Grid Section -->
            <div class="movies-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
                <?php
                    // Get the current date
                    $today = date("Y-m-d");

                    // Query to fetch movies from the database
                    $qry2 = mysqli_query($con, "SELECT * FROM tbl_movie");

                    // Loop through each movie record
                    while ($m = mysqli_fetch_array($qry2)) {
                ?>

                <!-- Movie Box -->
                <div class="movie-box" style="hight: 100px;min-width: 250px; max-width: 250px;border: 1px solid #ddd; padding: 15px; boxsizing: 200px; border-box; border-radius: 8px; background-color: #f9f9f9; text-align: center;">
                    <!-- Movie Image -->
                    <div class="movie-image" style="margin-bottom: 15px;">
                        <a href="about.php?id=<?php echo $m['movie_id'];?>">
                            <img src="<?php echo $m['image']; ?>" alt="<?php echo $m['movie_name']; ?>" style="width: 100%; height: auto; border-radius: 8px;">
                        </a>
                    </div>
                    <!-- Movie Details -->
                    <div class="movie-details">
                        <!-- Movie Title -->
                        <h4 class="h-text">
                            <a href="about.php?id=<?php echo $m['movie_id'];?>" style="text-decoration:none; color: #333;">
                                <?php echo $m['movie_name']; ?>
                            </a>
                        </h4>
                        <!-- Movie Cast -->
                        <p>Cast: <span class="color2" style="color: #666;"><?php echo $m['cast']; ?></span></p>
                    </div>
                </div>

                <?php
                    } // End of while loop
                ?>

            </div>
            <!-- End of Movie Grid Section -->

        </div>
        <div class="clear"></div>
    </div>
</div>

<?php include('footer.php'); ?>
