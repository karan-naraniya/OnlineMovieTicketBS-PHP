<?php include('header.php'); ?>

<div class="content" style="padding: 50px 20px; background-color: #f8f8f8;">
    <div class="wrap" style="max-width: 1200px; margin: 0 auto;">

        <!-- Movie Section -->
        <div class="movie-section" style="background-color: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
            
            <!-- Selected Movie -->
            <div class="selected-movie">
                <?php
                $qry2 = mysqli_query($con, "SELECT * FROM tbl_movie WHERE movie_id='" . $_GET['id'] . "'");
                $movie = mysqli_fetch_array($qry2);
                ?>
                <div class="movie-header" style="text-align: center; margin-bottom: 40px;">
                    <h2 class="movie-title" style="font-size: 36px; margin-bottom: 20px; color: #444;"><?php echo $movie['movie_name']; ?></h2>
                    <div class="movie-details" style="display: flex; justify-content: center; align-items: center; margin-bottom: 40px;">
                        <!-- Movie Image -->
                        <div class="movie-image" style="flex: 1; margin-right: 20px;">
                            <img src="<?php echo $movie['image']; ?>" alt="Movie Image" class="large-image" style="max-width: 500px; width: 100%; height: auto; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);"/>
                        </div>
                        <!-- Movie Information -->
                        <div class="movie-info" style="flex: 2; text-align: left;">
                            <p style="font-size: 16px; margin-bottom: 10px;"><b>Cast:</b> <?php echo $movie['cast']; ?></p>
                            <p style="font-size: 16px; margin-bottom: 10px;"><b>Release Date:</b> <?php echo date('d-M-Y', strtotime($movie['release_date'])); ?></p>
                            <p style="font-size: 16px; margin-bottom: 10px;"><b>Description:</b> <?php echo $movie['desc']; ?></p>
                            <a href="<?php echo $movie['video_url']; ?>" target="_blank" class="watch-trailer-btn" style="padding: 10px 20px; background-color: #f39c12; color: white; text-decoration: none; border-radius: 5px; font-size: 16px; margin-top: 10px;">Watch Trailer</a>
                        </div>
                    </div>
                </div>

                <!-- Available Shows -->
                <div class="available-shows" style="margin-top: 40px;">
                    <h3 style="color: #444; text-align: center;">Available Shows</h3>
                    <?php
                    $s = mysqli_query($con, "SELECT DISTINCT theatre_id FROM tbl_shows WHERE movie_id='" . $movie['movie_id'] . "'");
                    if (mysqli_num_rows($s)) {
                    ?>
                        <table class="shows-table" style="width: 100%; border-collapse: collapse; margin-top: 20px; text-align: center;">
                            <thead>
                                <tr>
                                    <th style="padding: 12px; text-align: center; font-size: 16px; background-color: #f39c12; color: white;">Theatre</th>
                                    <th style="padding: 12px; text-align: center; font-size: 16px; background-color: #f39c12; color: white;">Show Timings</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                while ($shw = mysqli_fetch_array($s)) {
                                    $t = mysqli_query($con, "SELECT * FROM tbl_theatre WHERE id='" . $shw['theatre_id'] . "'");
                                    $theatre = mysqli_fetch_array($t);
                                ?>
                                    <tr>
                                        <td style="padding: 12px;"><?php echo $theatre['name'] . ", " . $theatre['place']; ?></td>
                                        <td style="padding: 12px;">
                                            <?php
                                            $tr = mysqli_query($con, "SELECT * FROM tbl_shows WHERE movie_id='" . $movie['movie_id'] . "' AND theatre_id='" . $shw['theatre_id'] . "'");
                                            while ($shh = mysqli_fetch_array($tr)) {
                                                $ttm = mysqli_query($con, "SELECT * FROM tbl_show_time WHERE st_id='" . $shh['st_id'] . "'");
                                                $ttme = mysqli_fetch_array($ttm);
                                            ?>
                                                <a href="check_login.php?show=<?php echo $shh['s_id']; ?>&movie=<?php echo $shh['movie_id']; ?>&theatre=<?php echo $shw['theatre_id']; ?>" class="show-time-btn" style="padding: 10px 20px; background-color: #3498db; color: white; text-decoration: none; border-radius: 5px; font-size: 16px; margin-top: 5px; display: inline-block;"><?php echo date('h:i A', strtotime($ttme['start_time'])); ?></a>
                                            <?php
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    <?php
                    } else {
                    ?>
                        <p style="text-align: center; font-size: 16px;">No shows available currently. Please check back later.</p>
                    <?php
                    }
                    ?>
                </div>
            </div>

            <!-- Other Movies Section -->
            <div class="other-movies" style="margin-top: 60px;">
                <h3 style="color: #444; text-align: center;">Other Movies</h3>
                <div class="movies-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 20px;">
                    <?php
                    $qry3 = mysqli_query($con, "SELECT * FROM tbl_movie WHERE movie_id != '" . $_GET['id'] . "'");
                    while ($m = mysqli_fetch_array($qry3)) {
                    ?>
                        <div class="movie-card" style="background-color: #fff; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; transition: transform 0.3s ease-in-out;">
                            <a href="about.php?id=<?php echo $m['movie_id']; ?>" style="text-decoration: none;">
                                <div class="movie-card-image" style="border-bottom: 1px solid #ddd;">
                                    <img src="<?php echo $m['image']; ?>" alt="Movie Image" style="width: 100%; height: auto;"/>
                                </div>
                                <div class="movie-card-info" style="padding: 15px; text-align: center;">
                                    <h4 style="font-size: 18px; color: #333;"><?php echo $m['movie_name']; ?></h4>
                                    <p style="font-size: 14px; color: #777;"><b>Cast:</b> <?php echo $m['cast']; ?></p>
                                </div>
                            </a>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include('footer.php'); ?>
