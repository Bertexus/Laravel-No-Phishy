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
					<h1 class="aboutUs-main-header">For Everyone, by Anti-phishers</h1>
					<p class="aboutUs-texts">We are a small group of students on a task to make your internet journey safe. To minimize the chances of entering suspicious websites, we developed a quick and simple, but effective, website checker that verifies if the website you're plannnig to enter is known for phishing or not. Ofcourse, an API is the core part of our website that does most of the job. We intend to improve this web app to further ensure your internet browsing adventure. Be safe out there buddy. And remember, beware of phishers!</p>
			</header>
					
			<section class = "team-pics-row1">
				<div class="team-pics">
					<img class = "team-pics-row1-left" alt="team-pics-row1-left" src = "{{asset('front_assets/images/aecl.png')}}">
					<h3 class = "name">Aecl Batingal</h3>
					<p class = "yrLvl">BSIT - 2ND Year College</p>
				</div>

				<div class="team-pics">
					<img class = "team-pics-row1-middle" alt="team-pics-row1-middle" src = "{{asset('front_assets/images/edlian.png')}}">
					<h3 class = "name">Edlian Paul B. Baran</h3>
					<p class = "yrLvl">BSIT - 2ND Year College</p>
				</div>

				<div class="team-pics">
					<img class = "team-pics-row1-right" alt="team-pics-row1-right" src = "{{asset('front_assets/images/jeremiah.png')}}">
					<h3 class = "name">Jeremiah A. Pereze</h3>
					<p class = "yrLvl">BSIT - 2ND Year College</p>
				</div>
			</section>

			<section class = "team-pics-row2">
				<div class="team-pics">
					<img class = "team-pics-row2-left" alt="team-pics-row2-left" src = "{{asset('front_assets/images/bert.png')}}">
					<h3 class = "name">Eriberto B. Panerio Jr.</h3>
					<p class = "yrLvl">BSIT - 2ND Year College</p>
				</div>

				<div class="team-pics">
					<img class = "team-pics-row2-right" alt="team-pics-row2-right" src = "{{asset('front_assets/images/burt.png')}}">
					<h3 class = "name">Burt Emil Blasco</h3>
					<p class = "yrLvl">BSIT - 2ND Year College</p>
				</div>

			</section>
		</div>
			
		<!---bottom icons--->
		<section class = "bottom-icons"> 
			<div class = "bottom-ic">
				<img class = "bottom-left-icon" alt="bottom-left-icon" src = "{{asset('front_assets/images/undraw_Search_re_x5gq.png')}}">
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
			<a href = "{{url('/')}}">
				<button>BACK TO MAIN PAGE</button>
			</a>
		</div>
			
	</body>
</html>