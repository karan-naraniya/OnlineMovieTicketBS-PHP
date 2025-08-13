<html>
<head>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    
        <style>
        
        

        .movies-container {
            display: flex;
            gap: 20px;
            overflow-x: auto;
            width: 100%;
            padding-bottom: 10px;
        }

        /* Styling for each movie box (applies to both upcoming and films in theaters) */
        .movie-box {
            min-width: 250px;
            max-width: 250px;
            border: 1px solid #ddd;
            padding: 15px;
            box-sizing: border-box;
            border-radius: 8px;
            background-color:rgba(249, 249, 249, 0.64);
            position: relative;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        /* Hover effect to make the box slide up and add shadow */
        .movie-box:hover {
            transform: translateY(-10px); /* Moves the box up */
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2); /* Adds a shadow to give it a "pop-up" effect */
        }

        /* Image inside the box */
        .movie-image img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            transition: transform 0.3s ease;
        }

        /* Hover effect on the image to zoom in */
        .movie-box:hover .movie-image img {
            transform: scale(1.0); /* Zoom in on the image */
        }

        /* Title and other text styling */
        .movie-details {
            text-align: center;
        }

        .movie-details h3 {
            font-size: 18px;
            color: #333;
        }

        .movie-details p {
            font-size: 14px;
            color: #555;
        }

        /* For Films in Theaters */
        .film-box {
            border: 1px solid #ddd;
            padding: 15px;
            box-sizing: border-box;
            border-radius: 8px;
            background-color: #f9f9f9;
            position: relative;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            gap: 25px;
            width: 100%;
            max-width: 400px;
        }

        /* Hover effect on film boxes */
        .film-box:hover {
            transform: translateY(-10px); /* Moves the box up */
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2); /* Adds a shadow */
        }

        /* For film image */
        .film-image img {
            width: 180px;
            height: auto;
            border-radius: 8px;
            transition: transform 0.3s ease;
        }

        /* For film image zoom effect */
        .film-box:hover .film-image img {
            transform: scale(1.0); /* Zoom in on the film image */
        }
        </style>
    
<!-- <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet"> -->

<!-- <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet"> -->

</head>
<body>
<?php
include('header.php');
?>
-----
<div class="content-top" style="display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 100vh; width: 100%; padding: 20px;">
    <!-- Upcoming Movies Section -->
    <div class="listview_1_of_3 images_1_of_3" style="width: 100%; max-width: 1200px; margin-bottom: 30px;">
    <h2 style="color: gold; text-align: center; font-family: 'Poppins', sans-serif;">Upcoming Movies</h2>

    <!-- <h2 style="color: gold; text-align: center; font-family: 'Roboto', sans-serif;">Upcoming Movies</h2> -->

        <div class="movies-container" style="display: flex; gap: 20px; overflow-x: auto; width: 100%; padding-bottom: 10px;">
            <?php 
            // Query to get the latest 5 upcoming movies
            $qry3 = mysqli_query($con, "SELECT * FROM tbl_news LIMIT 5");
            
            while ($n = mysqli_fetch_array($qry3)) {
            ?>
            <div class="movie-box" style="min-width: 250px; max-width: 250px; border: 1px solid #ddd; padding: 15px; box-sizing: border-box; border-radius: 8px; background-color: #f9f9f9;">
                <div class="movie-image" style="text-align: center; margin-bottom: 15px;">
                    <img src="admin/<?php echo $n['attachment'];?>" alt="<?php echo $n['name']; ?>" style="width: 100%; height: auto; border-radius: 8px;">
                </div>
                <div class="movie-details" style="text-align: center;">
                    <h3 style="font-size: 18px; color: #333;"><?php echo $n['name']; ?></h3>
                    <p style="font-size: 14px; color: #555;"><strong>Cast:</strong> <?php echo $n['cast']; ?></p>
                    <p style="font-size: 14px; color: #555;"><strong>Release Date:</strong> <?php echo $n['news_date']; ?></p>
                    <p style="font-size: 14px; color: #555; text-align: justify;"><?php echo $n['description']; ?></p>
                </div>
            </div>
            <?php
            }
            ?>
        </div>
    </div>      

    <!-- Movie Trailers Section with SEM Pattern -->
    <div class="listview_1_of_3 images_1_of_3" style="width: 100%; max-width: 1200px; margin-bottom: 30px;">
        <h2 style="color:gold; text-align: center;">Movie Trailers</h2>
        <div class="movie-trailer-container" style="display: flex; gap: 20px; overflow-x: auto; width: 100%; padding-bottom: 10px;">
            <?php 
            $qry4 = mysqli_query($con, "SELECT * FROM tbl_movie ORDER BY rand() LIMIT 6");
            while ($nm = mysqli_fetch_array($qry4)) {
            ?>
            <div class="movie-trailer-box" style="min-width: 250px; max-width: 250px; border: 1px solid #ddd; padding: 15px; box-sizing: border-box; border-radius: 8px; background-color: #f9f9f9; text-align: center;">
                <div class="trailer-image" style="margin-bottom: 15px;">
                    <a href="<?php echo $nm['video_url'];?>" target="_blank">
                        <img src="<?php echo $nm['image'];?>" alt="<?php echo $nm['movie_name'];?>" style="width: 100%; height: auto; border-radius: 8px;">
                    </a>
                </div>
                <div class="trailer-details">
                    <a href="<?php echo $nm['video_url'];?>" target="_blank" style="font-size: 14px; color: #333; text-decoration: none; font-weight: bold;"><?php echo $nm['movie_name'];?></a>
                </div>
            </div>
            <?php
            }
            ?>
        </div>
    </div>    

    <!-- Films in Theaters Section (Updated to match Upcoming Movies box size) -->
    <div class="listview_1_of_3 images_1_of_3" style="width: 100%; max-width: 1200px; margin-bottom: 30px;">
        <h2 style="color:gold; text-align: center;">Films in Theaters</h2>
        <div class="films-container" style="display: flex; gap: 20px; overflow-x: auto; width: 100%; padding-bottom: 10px;">
            <?php
            // Fetch movies that are currently in theaters
            $qry2 = mysqli_query($con, "SELECT * FROM tbl_movie WHERE status='0' ORDER BY rand() LIMIT 5");

            // Check if the query executed successfully
            if ($qry2) {
                while ($m = mysqli_fetch_array($qry2)) {
            ?>
            <div class="film-box" style="min-width: 250px; max-width: 250px; border: 1px solid #ddd; padding: 15px; box-sizing: border-box; border-radius: 8px; background-color: #f9f9f9; display: flex; flex-direction: column; align-items: center;">
                <!-- Movie Poster (on the left side) -->
                <div class="film-image" style="text-align: center; margin-bottom: 15px;">
                    <a href="about.php?id=<?php echo $m['movie_id']; ?>">
                        <img src="<?php echo $m['image']; ?>" alt="Poster of <?php echo $m['movie_name']; ?>" style="width: 100%; height: auto; object-fit: cover; border-radius: 8px;">
                    </a>
                </div>

                <!-- Film Details (on the right side) -->
                <div class="film-details" style="text-align: center;">
                    <a href="about.php?id=<?php echo $m['movie_id']; ?>" style="font-size: 18px; color: #333; text-decoration: none; font-weight: bold; display: block; margin-bottom: 10px;"><?php echo $m['movie_name']; ?></a>
                    <span class="data" style="font-size: 14px; color: #555; display: block; margin-bottom: 8px;">Release Date: <?php echo $m['release_date']; ?></span>
                    <span class="data" style="font-size: 14px; color: #555; display: block; margin-bottom: 8px;">Cast: <?php echo $m['cast']; ?></span>
                    <span class="data" style="font-size: 14px; color: #555; text-align: justify; display: block; margin-top: 10px;"><?php echo $m['desc']; ?></span>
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
</div>








    
	
	
    

        
        </div>
    </div>

    
</div>


         
	


        

<?php include('footer.php');?>
</div>

<?php include('searchbar.php');?>
</body>
</html>




	