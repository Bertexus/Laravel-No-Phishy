<html>
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>NoPhishy</title>
		<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600&display=swap" rel="stylesheet">
		<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap" rel="stylesheet">
		<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700&display=swap" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="{{asset('front_assets/style.css')}}">
	</head>
	<body>
		<div class = "upper-title">
			<img class ="logo" alt="logo" src="{{asset('front_assets/images/pngtree-shield-with-a-check-mark-logo-png-image_1870453.jpg')}}">
			<h2>Quick Phishing Verification</h2>
		</div>

		<div class = "background-image">
			<header>
				<h1 class = "main-title">Protect yourself from Phishers!</h1>
				<h3 class = "sub-title">Ensure your <em>Internet Safety</em> with NoPhishy</h3>
			</header>
			<div class = "form">
				<form action="/verify" method="post">
					@csrf
					<input type="text" name="url" placeholder="Verify URL here..." required/>
					<input type="submit" name="verify" value="VERIFY">	
				</form>	
			</div>
			<div class = "output">
			<?php 
       			$safeImage = '../front_assets/images/pngfind.com-green-circle-png-1118219.png';
        		$errorImage = '../front_assets/images/alert-icon-1562.png';

        		if(isset($scam) && !empty($scam)) {
        			if($scam == "False") {
						$URLresponse = '<img src="' . $safeImage . '" width=200 height=200" />';
            			$is_Safe = 'Website is Safe!';
				} elseif($scam == "Invalid") {
					$URLresponse = '<img src="' . $errorImage . '" width=300 height=250" />';
            		$is_Safe = 'Website is Invalid!';
				} else {
					$URLresponse = '<img src="' . $errorImage . '" width=300 height=250" />';
            		$is_Safe = 'Website is Unsafe!';
				}
					echo $URLresponse;
            		echo "<br>";
            		echo $is_Safe;
        		}
			?>
				<form action="/" method="post">
					@csrf
					<input type="submit" name="reset" value="RESET">	
				</form>
			</div>		
		</div>

		<!---bottom icons--->
		<section class = "bottom-icons"> 
			<div class = "bottom-ic">
				<img class = "bottom-left-icon" alt="bottom-left-icon" src ="{{asset('front_assets/images/undraw_Search_re_x5gq.png')}}">
				<h3 class = " desc">Easy to Use</h3>
				<p class = "description">Easily paste the url in the searchbar to detect phishing activity</p>
			</div>

			<div class ="bottom-ic">
				<img class = "bottom-middle-icon" alt="bottom-middle-icon" src = "{{asset('front_assets/images/undraw_Notify_re_65on.png')}}">
				<h3 class = " desc">Detects Phishy Websites</h3>
				<p class = "description">Determines whether the entered website is known for fishing or not</p>
			</div>

			<div class = "bottom-ic">
				<img class = "bottom-right-icon" alt="bottom-right-icon" src = "{{asset('front_assets/images/undraw_Code_review_re_woeb.png')}}">
				<h3 class = " desc">Fully Responsive</h3>
				<p class = "description">Quickly responds to user input</p>
			</div>
		</section>

		<h2 class ="about">About NoPhishy</h2>
		<hr>
		<div class = "features-grid-container">

			<!---first row--->
			<div class ="d-flex-r features-grid-row" id="first-row">
				<div class = "features-grid-row-img1">
					<img class="img1" src="{{asset('front_assets/images/Best-Cherry-MX-Brown-Keyboard-1-1024x616.jpg')}}">
				</div>
				<div class="first-row-descriptions">
					<h2 class="first-row-title">Easy to Use Web Application</h2>
					<div>
						<p class = "first-row-text-desc">It's as easy as copying and pasting the URL of a website in the verification bar.
						No sign ups or other requirements needed to use this Web App.</p>
					</div>
				</div>
			</div>

			<!---second row--->
			<div class ="d-flex-r features-grid-row" id="second-row">
				<div class = "features-grid-row-img2">
					<img class="img2" src="{{asset('front_assets/images/Phishing-attach-feature-img.png')}}">
				</div>
				<div class="second-row-descriptions">
					<h2 class="second-row-title">Detects Suscpicious Websites</h2>
					<div>
						<p class = "second-row-text-desc">Be wary of suspicious websites that require the user's personal information. 
						Immediately verify the skeptical site with NoPhishy to ensure your online safety!</p>
					</div>
				</div>
			</div>

			<!---third row--->
			<div class ="d-flex-r features-grid-row" id="third-row">
				<div class = "features-grid-row-img3">
					<img class="img3" src="{{asset('front_assets/images/259398959_655844465762934_4646395645892850221_n.jpg')}}">
				</div>
				<div class="third-row-descriptions">
					<h2 class="third-row-title">Fully Responsive to User Input</h2>
					<div>
						<p class = "third-row-text-desc">NoPhishy immediately responds to user input by verifying the entered URL for phishing activities. It uses an API to get the job done and prevents you from taking the bait of the phishers.</p>
					</div>
				</div>
			</div>
		</div>
		<br>
		<hr>
		<div class = "boutUs">
			<a href = "{{url('/about')}}">
				<button>ABOUT</button>
			</a>
		</div>
	</body>
</html>