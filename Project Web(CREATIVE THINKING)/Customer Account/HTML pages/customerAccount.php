<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../CSS/profile.css">
    <link rel="stylesheet" href="../CSS/bootstrap.css">
    <!--link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" />
    --> <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Color configuration for Tailwind CSS -->
    <script>
        tailwind.config = {
          theme: {
            extend: {
              colors: {
                color0: '#EBEFF8',
                color1: '#080780',
                color2: '#FF66C4',
                color3: 'rgb(255, 255, 255,0.1)',
                color4: 'rgb(255, 255, 255,0.4)',
                color5: '#B62A81',
              }
            }
          }
        }
    </script>
</head>
<body class="h-screen border-2 border-[#3963A4]">
  <?php
  include('../../Main page/HTML pages/mysql_connect.php');
  $EMAIL=$_GET['id'];
  $data = mysqli_query($connexion, "SELECT * FROM client WHERE email='$EMAIL'");
  $data1 = mysqli_query($connexion, "SELECT * FROM login WHERE email='$EMAIL'");
  $row = mysqli_fetch_array($data);
  $row1 = mysqli_fetch_array($data1);
  ?>
  <!--Navbar -->
  <div id="navbar" class="  w-full px-20 border-b-2 border-[#3963A4]">
    <header class="flex flex-row items-center w-full relative text-black">
      <a  href="#" id="dropDownMenuLink" >
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-10 h-10 hover:bg-[#ebeff8]">
          <path fill-rule="evenodd" d="M2 3.75A.75.75 0 0 1 2.75 3h10.5a.75.75 0 0 1 0 1.5H2.75A.75.75 0 0 1 2 3.75ZM2 8a.75.75 0 0 1 .75-.75h10.5a.75.75 0 0 1 0 1.5H2.75A.75.75 0 0 1 2 8Zm0 4.25a.75.75 0 0 1 .75-.75h10.5a.75.75 0 0 1 0 1.5H2.75a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
        </svg>                  
      </a> 
      <div class=" flex justify-between items-center">
        <a class=" flex items-center w-3/4 relative" href="#" >
          <img class="w-1/3" src="../Pictures/Logo2.png" alt="Logo">
            <h1 href="#" class="text-base text-sm lg:text-lg absolute left-1/4">CREATIVE <br> THINKING</h1>
        </a>
        <nav class="flex justify-between items-center lg:space-x-8 lg:text-base text-sm space-x-4 absolute right-4 lg:right-12">
          <ul class="flex lg:space-x-8 space-x-3">
            <li class="pt-3">
              <a class="hover:underline" href="aboutUs.php" target="_blank">GET HELP</a>
            </li>
              <!--li class="pt-3">
                <a class="hover:underline" href="#footer">CONTACT</a>
              </li-->
            <li>
              <div id="settingsIcon" class="hover:cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#B62A81" class="w-10 h-10">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 0 1 1.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.559.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.894.149c-.424.07-.764.383-.929.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 0 1-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.398.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 0 1-.12-1.45l.527-.737c.25-.35.272-.806.108-1.204-.165-.397-.506-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 0 1 .12-1.45l.773-.773a1.125 1.125 0 0 1 1.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894Z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                </svg>
              </div>
            </li>
          </ul>
          <div id="profileIcon" class="hover:cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="#B62A81" class="w-12 h-12">
              <path fill-rule="evenodd" d="M15 8A7 7 0 1 1 1 8a7 7 0 0 1 14 0Zm-5-2a2 2 0 1 1-4 0 2 2 0 0 1 4 0ZM8 9c-1.825 0-3.422.977-4.295 2.437A5.49 5.49 0 0 0 8 13.5a5.49 5.49 0 0 0 4.294-2.063A4.997 4.997 0 0 0 8 9Z" clip-rule="evenodd" />
            </svg>
          </div> 
        </nav>
      </div> 
      <nav id="menu" class="hidden absolute top-20 text-center bg-white shadow-md  py-3 px-5 mt-3 rounded  right-3 z-10">
        <a id="settingsLink" class="block ml-5 text-gray-800 hover:cursor-pointer hover:text-blue-500">Settings</a>
        <ul class="flex items-center justify-center space-x-3">
          <li class="pt-3">
            <a class="hover:underline" href="#offer">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4">
                <path fill-rule="evenodd" d="M2 4.75A2.75 2.75 0 0 1 4.75 2h3a2.75 2.75 0 0 1 2.75 2.75v.5a.75.75 0 0 1-1.5 0v-.5c0-.69-.56-1.25-1.25-1.25h-3c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h3c.69 0 1.25-.56 1.25-1.25v-.5a.75.75 0 0 1 1.5 0v.5A2.75 2.75 0 0 1 7.75 14h-3A2.75 2.75 0 0 1 2 11.25v-6.5Zm9.47.47a.75.75 0 0 1 1.06 0l2.25 2.25a.75.75 0 0 1 0 1.06l-2.25 2.25a.75.75 0 1 1-1.06-1.06l.97-.97H5.25a.75.75 0 0 1 0-1.5h7.19l-.97-.97a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
              </svg>
            </a>
          </li>
          <li class="pt-3">
            <a class="hover:underline text-gray-800" href="../../Main page/HTML pages/home.php">Sign out</a>
          </li>
        </ul>
      </nav>
    </header>
  </div>
  <!--Drop-down menu, Website, Portfolio, Setting and Application-->
  <div id="content1" class=" flex flex-row h-3/4">

    <!--Drop-down menu-->
    <div id="dropDownMenu" class="w-1/4 pl-4 py-20 border-r-2 border-[#3963A4] text-center">
      <ul class="flex items-center justify-center space-x-3">
        <li class="pt-3">
          <a class="hover:underline">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="#B62A81" class="w-12 h-12">
              <path fill-rule="evenodd" d="M15 8A7 7 0 1 1 1 8a7 7 0 0 1 14 0Zm-5-2a2 2 0 1 1-4 0 2 2 0 0 1 4 0ZM8 9c-1.825 0-3.422.977-4.295 2.437A5.49 5.49 0 0 0 8 13.5a5.49 5.49 0 0 0 4.294-2.063A4.997 4.997 0 0 0 8 9Z" clip-rule="evenodd" />
            </svg>
          </a>
        </li>
        <li class="pt-3">
          <a id="profileLink" class="hover:underline hover:cursor-pointer text-[#080780] font-bold">Your Profile</a>
        </li>
      </ul>
      <div id="chooseProjectLink" class="block text-[#080780] hover:cursor-pointer pl-2 pt-10 hover:underline hover:text-blue-500">New Project</div>
      <div id="yourProjectsLink" class="block text-[#080780] 
       hover:cursor-pointer pl-2 pt-10 hover:underline hover:text-blue-500 pb-4">Your Projects</div>  
    </div>

    <!--Choose a project-->
    <div id="chooseProject" class= " w-full text-center pt-10 pb-10">
      <p class="text-3xl text-color1">Choose a project</p>
      <div class="flex flex-col items-center md:flex-row md:justify-evenly px-10 py-12">
          <!-- Map 1 -->
          <div class="flex flex-col md:w-1/5 shadow-xl hover:shadow-2xl mb-12 md:mb-0">
            <img src="../Pictures/picture8.png" alt="">
            <a href="#" id="websiteLink" onclick="websiteLink()" class="text-xl pb-5 hover:text-color1 hover:underline">Website</a>
          </div>
          <!-- Map 2 -->
          <div class="flex flex-col md:w-1/5 shadow-xl hover:shadow-2xl mb-12 md:mb-0">
            <img src="../Pictures/picture9.png" alt="">
            <a href="#" class="text-xl pb-5 hover:text-color1 hover:underline">Portfolio</a>
         </div>
         <!-- Map 3 -->
         <div class="flex flex-col md:w-1/5 shadow-xl hover:shadow-2xl mb-12 md:mb-0">
            <img src="../Pictures/picture10.png" alt="">
            <a href="#" class="text-xl pb-5 hover:text-color1 hover:underline">Application</a>
         </div>
      </div> 
      <!--div class="flex flex-col items-center md:flex-row md:justify-evenly px-10 py-12">
          <!- Map 1 ->
          <div class="flex flex-col md:w-1/5 shadow-xl hover:shadow-2xl mb-12 md:mb-0">
            <img src="../Pictures/picture8.png" alt="">
            <a href="#" id="websiteLink" onclick="websiteLink()" class="text-xl pb-5 hover:text-color1 hover:underline">Website</a>
          </div>
          <!- Map 2 ->
          <div class="flex flex-col md:w-1/5 shadow-xl hover:shadow-2xl mb-12 md:mb-0">
            <img src="../Pictures/picture9.png" alt="">
            <a href="#" class="text-xl pb-5 hover:text-color1 hover:underline">Portfolio</a>
         </div>
         <!- Map 3 ->
         <div class="flex flex-col md:w-1/5 shadow-xl hover:shadow-2xl mb-12 md:mb-0">
            <img src="../Pictures/picture10.png" alt="">
            <a href="#" class="text-xl pb-5 hover:text-color1 hover:underline">Application</a>
         </div>
      </div--> 
    </div>

    <!--Website-->
 <div id="website" class="hidden w-full flex flex-col items-center mt-10" >
      <form class="our-form" action="website_db.php" method="post">
        <p class="text-3xl text-color1 text-center pb-10">Website</p>
        <div class="inputs">
          <div class="one-input"><input type="text" name="titleProject"  class="our-input mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"  placeholder="Title*" required="required" aria-required="true" ></div>
          <div class="one-input">Start date*<input type="date" name="start" class="our-input  mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm" required></div>
          <div class="one-input">End date*<input type="date" name="end" class="our-input  mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm" required> </div>
        </div>
        <div class="text-descrip">
          <textarea name="description" id="" rows="4" placeholder="Project description*" class="p-2 border border-color0 rounded bg-color0 focus:outline-none focus:bg-white"></textarea><br>
        </div>
        <!--Pages-->    
        <div id="page">
          <div class="ml-2">
            <p class=" text-black font-bold">Pages</p>
            <div class="w-full border border-black rounded">
              <div id="addPage" class="p-2">
                <!--title-->
                <div class="mb-3 mt-3">
                    <label for="total">Number of pages:</label>
                    <input type="number" id="numberPages" name="numberPages" onkeyup="total(this.value)" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">   
                    </input>
                </div>
                <div class="mt-3 mb-3">
                  <input type="text" placeholder="Title" name="titlePage" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
                </div>
                <!--Description-->
                <div class="mt-3 mb-3">
                  <textarea name="content" id="" rows="4" placeholder="Description*" class="p-2 bg-color0 border border-color0 rounded focus:bg-white  focus:outline-none"></textarea><br>  
                </div>
                 <!--Design-->
                <div class="mt-3 mb-3">
                  <p class=" text-color1">Design(optional)</p>
                  <div class="flex items-center justify-center w-full">
                    <label for="dropzone-file" class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-bray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                      <div class="flex flex-col items-center justify-center pt-5 pb-6">
                        <svg class="w-8 h-8 mb-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                        </svg>
                        <p class="mb-2 text-sm text-gray-500 dark:text-gray-400"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">SVG, PNG, JPG or GIF (MAX. 800x400px)</p>
                      </div>
                      <input id="dropzone-file" type="file" class="hidden" />
                    </label>
                  </div>    
                </div>
              </div> 
              <div class="pl-2 pr-2 pb-2">
                <button id="addPageButton" class="border-2 border-gray-300 rounded p-2 w-full hover:bg-color0">+ Add a page</button>    
              </div>
            </div>
          </div>
        </div>
        <input type="text" name='ID' class="hidden" value = '<?php echo $row['ID']; ?>'>
        <button type="submit" name="saveProject" class="submit-button p-2 hover:bg-white hover:border hover:border-indigo-500 hover:text-indigo-500" >Save</button>
    </form>
    <!--Price-->
    <div class="w-full bg-white flex flex-col items-center mb-3">
      <div class="container w-3/5 flex flex-row justify-center p-3 items-center border border-black rounded">
        <form class="w-full" action="website_db.php" method="post">
          <!-- Number of pages -->
          <p class="text-xl text-color1 underline pb-10">Price</p>
          <div class="mb-3">
            <label for="total">Number of pages:</label>
            <input type="number"  name="numberPages" onkeyup="total(this.value)" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">   
            </input>
          </div>

          <!-- Price -->
          <div class="mb-3">
            <label for="price">Price:</label>
            <?php $price = 200; ?>
            <input id="price" name="price" value='<?php $price; echo $price.'DH per page' ?>' class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">            
          </div>
              
          <!-- Total -->
          <div class="mb-3">
            <label for="total">Total:</label>
            <p id="total" name="total" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">    
            </p>
          </div>

          <!-- Payment Method -->
          <label for="total" class="text-[#080780] font-bold">Payment Method:</label>

          <!-- Credit Card -->
          <div class="mb-1 pt-4 flex flex-row items-center">
            <input type="radio" id="creditCard" name="paymentMethod" value="Credit Card" class="mr-2" onclick="creditCardInformation()">                    
            <label id="creditCard" class="pl-2 flex flex-row" >
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7 mr-2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
              </svg>  
                  Credit Card
            </label>
          </div>

          <!-- Credit Card Information -->
          <div  class=" flex flex-col items-center pt-4">
            <div id="creditCardInformation" class="hidden w-full relative">

              <!-- Card Number -->
              <label for="card number">Card number:</label>
              <input type="text" id="cardNumber" name="cardNumber" placeholder="Card number"
                class="mt-1 w-full  px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">
              <!--svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5 text-gray-400 absolute top-9 left-8">
                <path fill-rule="evenodd" d="M2.5 4A1.5 1.5 0 0 0 1 5.5V6h18v-.5A1.5 1.5 0 0 0 17.5 4h-15ZM19 8.5H1v6A1.5 1.5 0 0 0 2.5 16h15a1.5 1.5 0 0 0 1.5-1.5v-6ZM3 13.25a.75.75 0 0 1 .75-.75h1.5a.75.75 0 0 1 0 1.5h-1.5a.75.75 0 0 1-.75-.75Zm4.75-.75a.75.75 0 0 0 0 1.5h3.5a.75.75 0 0 0 0-1.5h-3.5Z" clip-rule="evenodd" />
              </svg-->

              <!-- Expiry Date -->
              <label for="expiry date">Expiry date:</label>
              <input type="date" id="expiryDate" name="expiryDate" placeholder="       Expiry Date"
                class="mt-1 w-full  px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">
              
              <!-- Security code -->
              <label for="security code">Security code:</label> 
              <input type="text" id="securityCode" name="securityCode" placeholder="---"
                 class="mt-1 w-full  px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">
               
              <!-- Country -->
              <label for="country">Country:</label> 
              <input type="text" id="country" name="country" placeholder=""
                 class="mt-1 w-full  px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">
            </div>
          </div>

          <!-- Paypal -->
          <div class="mb-3 flex flex-row items-center">
            <input type="radio" id="paypal" name="paymentMethod" value="Paypal" class="mr-4" onclick="paypalInformation()">
            <label>
              <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" id="paypal">
                <path fill="#139AD6" d="M49.2 28.2h-3.4c-.2 0-.4.2-.5.4l-1.4 8.8c0 .2.1.3.3.3H46c.2 0 .3-.1.3-.3l.4-2.5c0-.2.2-.4.5-.4h1.1c2.3 0 3.6-1.1 3.9-3.3.2-.9 0-1.7-.4-2.2-.6-.5-1.5-.8-2.6-.8m.4 3.3c-.2 1.2-1.1 1.2-2 1.2H47l.4-2.3c0-.1.1-.2.3-.2h.2c.6 0 1.2 0 1.5.4.2.1.2.4.2.9"></path>
                <path fill="#263B80" d="M24.7 28.2h-3.4c-.2 0-.4.2-.5.4l-1.4 8.8c0 .2.1.3.3.3h1.6c.2 0 .4-.2.5-.4l.4-2.4c0-.2.2-.4.5-.4h1.1c2.3 0 3.6-1.1 3.9-3.3.2-.9 0-1.7-.4-2.2-.6-.5-1.4-.8-2.6-.8m.4 3.3c-.2 1.2-1.1 1.2-2 1.2h-.5l.4-2.3c0-.1.1-.2.3-.2h.2c.6 0 1.2 0 1.5.4.1.1.2.4.1.9M35 31.4h-1.6c-.1 0-.3.1-.3.2l-.1.5-.1-.2c-.4-.5-1.1-.7-1.9-.7-1.8 0-3.4 1.4-3.7 3.3-.2 1 .1 1.9.6 2.5.5.6 1.2.8 2.1.8 1.5 0 2.3-.9 2.3-.9l-.1.5c0 .2.1.3.3.3H34c.2 0 .4-.2.5-.4l.9-5.6c-.1-.1-.3-.3-.4-.3m-2.3 3.2c-.2.9-.9 1.6-1.9 1.6-.5 0-.9-.2-1.1-.4-.2-.3-.3-.7-.3-1.2.1-.9.9-1.6 1.8-1.6.5 0 .8.2 1.1.4.3.3.4.8.4 1.2"></path>
                <path fill="#139AD6" d="M59.4 31.4h-1.6c-.1 0-.3.1-.3.2l-.1.5-.1-.2c-.4-.5-1.1-.7-1.9-.7-1.8 0-3.4 1.4-3.7 3.3-.2 1 .1 1.9.6 2.5.5.6 1.2.8 2.1.8 1.5 0 2.3-.9 2.3-.9l-.1.5c0 .2.1.3.3.3h1.5c.2 0 .4-.2.5-.4l.9-5.6c-.1-.1-.2-.3-.4-.3m-2.3 3.2c-.2.9-.9 1.6-1.9 1.6-.5 0-.9-.2-1.1-.4-.2-.3-.3-.7-.3-1.2.1-.9.9-1.6 1.8-1.6.5 0 .8.2 1.1.4.4.3.5.8.4 1.2"></path>
                <path fill="#263B80" d="M43.7 31.4H42c-.2 0-.3.1-.4.2L39.4 35l-1-3.2c-.1-.2-.2-.3-.5-.3h-1.6c-.2 0-.3.2-.3.4l1.8 5.3-1.7 2.4c-.1.2 0 .5.2.5h1.6c.2 0 .3-.1.4-.2l5.5-7.9c.3-.3.1-.6-.1-.6"></path>
                <path fill="#139AD6" d="m61.3 28.5-1.4 9c0 .2.1.3.3.3h1.4c.2 0 .4-.2.5-.4l1.4-8.8c0-.2-.1-.3-.3-.3h-1.6c-.1-.1-.2 0-.3.2"></path><path fill="#263B80" d="M12 25.2c-.7-.8-2-1.2-3.8-1.2h-5c-.3 0-.6.3-.7.6l-2 13.1c0 .3.2.5.4.5H4l.8-4.9v.2c.1-.3.4-.6.7-.6H7c2.9 0 5.1-1.2 5.8-4.5v-.3c-.1 0-.1 0 0 0 .1-1.3-.1-2.1-.8-2.9"></path>
                <path fill="#139AD6" d="M12.7 28.1v.3c-.7 3.4-2.9 4.5-5.8 4.5H5.4c-.3 0-.6.3-.7.6l-1 6.1c0 .2.1.4.4.4h2.6c.3 0 .6-.2.6-.5v-.1l.5-3.1v-.2c0-.3.3-.5.6-.5h.4c2.5 0 4.5-1 5-4 .2-1.2.1-2.3-.5-3-.1-.2-.3-.4-.6-.5"></path>
                <path fill="#232C65" d="M12 27.8c-.1 0-.2-.1-.3-.1-.1 0-.2 0-.3-.1-.4-.1-.8-.1-1.3-.1H6.2c-.1 0-.2 0-.3.1-.2.1-.3.3-.3.5l-.8 5.2v.2c.1-.3.4-.6.7-.6H7c2.9 0 5.1-1.2 5.8-4.5 0-.1 0-.2.1-.3-.2-.1-.3-.2-.5-.2-.3-.1-.3-.1-.4-.1">
                </path></svg>  
            </label>
          </div> 

          <!--Paypal Information--> 
          <div class="flex flex-col items-center">
            <div id="paypalInformation" class="hidden w-full pb-3 relative">

              <!-- Email -->
              <label for="email">Email:</label>
              <input type="email" id="cardNumber" name="cardNumber" placeholder="Email"
               class="mt-1 w-full  px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">
              
               <!-- Country -->
              <label for="country">Country:</label> 
              <input type="text" id="country" name="country" placeholder=""
                class="mt-1 w-full  px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">
            </div>
          </div>
          <!--Submit Payment-->
          <button type="submit" name="submitpayment" class="submit-button p-2 hover:bg-white hover:border hover:border-indigo-500 hover:text-indigo-500" >Submit payment</button>
        </form>
      </div>           
      </div>

    </div>
    <!--Portfolio-->
    <div id="portfolio" class="hidden w-full flex flex-col items-center m-8">
      <p class="text-3xl text-color1 text-center pb-10">Portfolio</p>
      <div class="w-3/4 " >
        <!--Profile-->
        <div id="profile" class="mt-5 mb-3">
          <div  class="flex flex-row justify-between">
            <p class="text-xl text-black font-bold  mb-3">Profile</p>
            <!--label id="lastNameLabel">Zouhair</label-->
            <button id="profileButton" type="button" class="px-2 text-4xl border-2 focus:outline-none border-gray-300 rounded hover:bg-[#C2C5CD]" >
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="hidden w-6 h-6">
                <path fill-rule="evenodd" d="M11.47 7.72a.75.75 0 0 1 1.06 0l7.5 7.5a.75.75 0 1 1-1.06 1.06L12 9.31l-6.97 6.97a.75.75 0 0 1-1.06-1.06l7.5-7.5Z" clip-rule="evenodd" />
              </svg>
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                <path fill-rule="evenodd" d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z" clip-rule="evenodd" />
              </svg>          
            </button>
          </div>
          <div class="hidden w-full"> 
          <form action="portfolio.php" method="post">
            <div class="mb-3">
              <label for="total">Number of pages:</label>
              <input type="number" name="numberPages" onkeyup="total2(this.value)" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">   
              </input>
            </div>
            <div class="mt-3 mb-3">
              <p class="text-xl text-color1">Description</p>
              <textarea id="my-textarea" name="description_profile" rows="5" class="w-full bg-color0 p-3 mt-1 focus:outline-none border rounded focus:bg-white focus:border-indigo-500 sm:text-sm placeholder-gray-500" placeholder="A brief description of yourself, your skills, and your professional goals."></textarea>
            </div>
            <!--button class="bg-[#3963A4] text-xl text-white rounded p-2 w-1/3 hover:bg-white hover:border  hover:bg-indigo-500">Save</button>
      --> </div>
        </div>
        <hr>

        <!--Formation-->
        <div id="formation" class="mt-5 mb-3">
          <div class="flex flex-row justify-between">
            <p class="text-xl text-black font-bold mb-3">Formation</p>
            <!--label id="lastNameLabel">Zouhair</label-->
            <button id="formationButton" type="button" class="px-2 text-4xl border-2 focus:outline-none border-gray-300 rounded hover:bg-[#C2C5CD]" >
              <svg  xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="hidden w-6 h-6">
                <path fill-rule="evenodd" d="M11.47 7.72a.75.75 0 0 1 1.06 0l7.5 7.5a.75.75 0 1 1-1.06 1.06L12 9.31l-6.97 6.97a.75.75 0 0 1-1.06-1.06l7.5-7.5Z" clip-rule="evenodd" />
              </svg>
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                <path fill-rule="evenodd" d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z" clip-rule="evenodd" />
              </svg>          
            </button>
          </div>
          <div class="hidden" class="mt-5 mb-3">
        <!--form action="portfolio.php" method="post"-->
          <div id="addFormation" class=" w-full border-2 border-gray-300 rounded"> 
            <div class="p-5 mb-3">
               <!--Formation-->
            <div class="mt-3 mb-3">
              <p class="text-xl text-color1">Formation</p>
                <div class="flex flex-row justify-between">
                <input type="text" name="formation" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
                </div>
            </div>
             <!--Institution-->
             <div class="mt-3 mb-3">
              <p class="text-xl text-color1">Institution</p>
                <div class="flex flex-row justify-between">
                <input type="text" name="institution" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
                </div>
            </div>
             <!--city-->
             <div class="mt-3 mb-3">
              <p class="text-xl text-color1">City</p>
                <div class="flex flex-row justify-between">
                <input type="text" name="city_formation" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
                </div>
            </div>
            <!--Start date-->
            <div class="mt-3 mb-3">
              <p class="text-xl text-color1">Start date</p>
                <div class="flex flex-row justify-between">
                <input type="month" name="start_date_formation" class="w-full mt-1 bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
              </div>
            </div>
            <!--End date-->
            <div class="mt-3 mb-3">
              <p class="text-xl text-color1">End date</p>
                <div class="flex flex-row justify-between">
                <input type="month" name="end_date_formation" class="w-full mt-1 bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
              </div>
            </div>
            <!--Description-->
            <div class="mt-3 mb-1">
              <p class="text-xl text-color1">Description</p>
              <textarea id="my-textarea" name="description_formation" rows="5" class="w-full mt-1 bg-color0 border rounded p-3 focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm placeholder-gray-500" placeholder="A brief description of yourself, your skills, and your professional goals."></textarea>
            </div>
            </div>
          </div>
            <div class=" w-full mt-1 border border-2 border-gray-300 rounded"> 
              <button id="addFormationButton" class=" border-2 border-gray-300 rounded p-2 w-full focus:outline-none hover:bg-[#C2C5CD]">+ Add a formation</button>
            </div>
            <!--button type="submit" name="save" class="bg-[#3963A4] text-xl text-white rounded mt-1 p-2 w-1/3 hover:bg-white hover:border  hover:bg-indigo-500">Save</button>
      -->  </div>
        <!--/form-->
        </div>
        <hr>
  
        <!--Professional Experience-->
        <div id="professionalExperience" class="mt-5 mb-3">
          <div class="flex flex-row justify-between">
            <p class="text-xl text-black font-bold mb-3">Professional experience</p>
            <button id="professionalExperienceButton" type="button" class="px-2 text-4xl border-2 focus:outline-none border-gray-300 rounded hover:bg-[#C2C5CD]" >
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="hidden w-6 h-6">
                <path fill-rule="evenodd" d="M11.47 7.72a.75.75 0 0 1 1.06 0l7.5 7.5a.75.75 0 1 1-1.06 1.06L12 9.31l-6.97 6.97a.75.75 0 0 1-1.06-1.06l7.5-7.5Z" clip-rule="evenodd" />
              </svg>
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                <path fill-rule="evenodd" d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z" clip-rule="evenodd" />
              </svg>          
            </button>
          </div>
          <div class="hidden">
          <!--form action="portfolio.php" method="post"-->
          <div id="addprofex" class="w-full border-2 border-gray-300 rounded"> 
            <div class="p-5 mb-3">
               <!--Job-->
            <div class="mt-3 mb-3">
              <p class="text-xl text-color1">Job</p>
                <div class="flex flex-row justify-between">
                <input type="text" name="job" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
                </div>
            </div>
             <!--Employer-->
             <div class="mt-3 mb-3">
              <p class="text-xl text-color1">Employer</p>
                <div class="flex flex-row justify-between">
                <input type="text" name="employer" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
                </div>
            </div>
             <!--city-->
             <div class="mt-3 mb-3">
              <p class="text-xl text-color1">City</p>
                <div class="flex flex-row justify-between">
                <input type="text" name="city_job" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
                </div>
            </div>
            <!--Start date-->
            <div class="mt-3 mb-3">
              <p class="text-xl text-color1">Start date</p>
                <div class="flex flex-row justify-between">
                <input type="month" name="start_date_job" class="w-full mt-1 bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
              </div>
            </div>
            <!--End date-->
            <div class="mt-3 mb-3">
              <p class="text-xl text-color1">End date</p>
                <div class="flex flex-row justify-between">
                <input type="month" name="end_date_job" class="w-full mt-1 bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
              </div>
            </div>
            <!--Description-->
            <div class="mt-3 mb-1">
              <p class="text-xl text-color1">Description</p>
              <textarea id="my-textarea" name="description_job" rows="5" class="w-full mt-1 bg-color0 border rounded p-3 focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm placeholder-gray-500" placeholder="A brief description of yourself, your skills, and your professional goals."></textarea>
            </div>
            </div>
            </div>
            <div class=" w-full mt-1 border border-2 border-gray-300 rounded"> 
              <button id="addJobButton" class=" border-2 border-gray-300 rounded p-2 w-full focus:outline-none hover:bg-[#C2C5CD]">+ Add a formation</button>
            </div>
            <!--button name="save" class="bg-[#3963A4] text-xl text-white rounded mt-1 p-2 w-1/3 hover:bg-white hover:bg-indigo-500">Save</button>  
          </form-->
          </div>
        </div>
        <hr>
  
        <!--Skill-->
        <div id="skill" class="mt-5 mb-3">
          <div class="flex flex-row justify-between">
            <p class="text-xl text-black font-bold mb-3">Skills</p>
            <button id="skillButton" type="button" class="px-2 pb-1 text-4xl border-2 focus:outline-none border-gray-300 rounded hover:bg-[#C2C5CD]" >
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="hidden w-6 h-6">
                <path fill-rule="evenodd" d="M11.47 7.72a.75.75 0 0 1 1.06 0l7.5 7.5a.75.75 0 1 1-1.06 1.06L12 9.31l-6.97 6.97a.75.75 0 0 1-1.06-1.06l7.5-7.5Z" clip-rule="evenodd" />
              </svg>
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                <path fill-rule="evenodd" d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z" clip-rule="evenodd" />
              </svg>          
            </button>
          </div>
          <div class="hidden w-full border-2 border-gray-300 rounded mt-2"> 
            <div id="addSkill" class="pl-5 pr-5 pt-5 ">
              <p class="text-xl text-color1 mt-3">Skill</p>
              <input name="skill" type="text" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
              <p class="text-xl text-color1 mt-3">Level</p>
              <input  type="range" name="rangeSkill">
            </div>
            <div class="pl-5 pr-5 pb-3">
              <button id="addSkillButton" class="border-2 mt-2 border-gray-300 rounded focus:outline-none p-2 w-full hover:bg-[#C2C5CD]">+ Add a skill</button>
            </div>
            <!--button name="save3" class="bg-[#3963A4] text-xl text-white rounded mb-5 ml-5 p-2 w-1/3 hover:bg-indigo-500">Save</button>
          </form-->
          </div>
        </div>
        <hr>    
        <!--Language-->
        <div id="language" class="mt-5 mb-3">
          <div class="flex flex-row justify-between">
            <p class="text-xl text-black font-bold mb-3">Languages</p>
            <button id="languageButton" type="button" class="px-2 pb-1 text-4xl border-2 border-gray-300 focus:outline-none rounded hover:bg-[#C2C5CD]">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="hidden w-6 h-6">
                <path fill-rule="evenodd" d="M11.47 7.72a.75.75 0 0 1 1.06 0l7.5 7.5a.75.75 0 1 1-1.06 1.06L12 9.31l-6.97 6.97a.75.75 0 0 1-1.06-1.06l7.5-7.5Z" clip-rule="evenodd" />
              </svg>
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                <path fill-rule="evenodd" d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z" clip-rule="evenodd" />
              </svg>          
            </button>
          </div>
          <div class="hidden w-full border-2 border-gray-300 rounded mt-2"> 
            <!--form action="portfolio.php" method="post"-->
            <div id="addLanguage" class="pr-5 pl-5 pt-5">
              <p class="text-xl text-color1 mt-3">Language</p>
              <input name="language" type="text" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
              <p class="text-xl text-color1 mt-3">Level</p>
              <input type="range" name="rangeLanguage" >
            </div>
            <div class="pl-5 pr-5 pb-3">
              <button id="addLanguageButton" class="border-2 mt-2 border-gray-300 rounded focus:outline-none p-2 w-full hover:bg-[#C2C5CD]">+ Add a language</button>
            </div>
            <input type="text" name='ID' class="hidden" value = '<?php echo $row['ID']; ?>'>
          
          </div>
          <button name="save" type="submit" class="bg-[#3963A4] text-xl text-white rounded mt-20  p-2 w-full hover:border hover:bg-indigo-500">Save</button>
</form>
        </div> 

        
      </div>
      <!--Price-->
      <div class="w-3/4 bg-white flex flex-col items-center mt-5 mb-3">
      <div class="container w-full flex flex-row justify-center p-3 items-center border border-black rounded">
        <form class="w-full">
          <!-- Number of pages -->
          <p class="text-xl text-color1 underline pb-10">Price</p>
          <div class="mb-3">
            <label for="total">Number of pages:</label>
            <input type="number" id="numberPages2" name="numberPages" onkeyup="total2(this.value)" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">   
            </input>
          </div>

          <!-- Price -->
          <div class="mb-3">
            <label for="price">Price:</label>
            <?php $price = 200; ?>
            <input id="price2" name="price" value='<?php $price; echo $price.'DH per page' ?>' class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">            
          </div>
          <script>
              function total2(value){
              var total = value*price;
              var newTotal = total - 50;
              document.getElementById('total2').innerHTML =`<del class="text-red-500">${total}DH</del> <ins class="text-color1">${newTotal}DH</ins>`;
              }
          </script>
          <!-- Total -->
          <div class="mb-3">
            <label for="total2">Total:</label>
            <p id="total2" name="total" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">    
            </p>
          </div>

          <!-- Payment Method -->
          <label for="total" class="text-[#080780] font-bold">Payment Method:</label>

          <!-- Credit Card -->
          <div class="mb-1 pt-4 flex flex-row items-center">
            <input type="radio" id="creditCard" name="paymentMethod" value="Credit Card" class="mr-2" onclick="creditCardInformation()">                    
            <label id="creditCard" class="pl-2 flex flex-row" >
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7 mr-2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
              </svg>  
                  Credit Card
            </label>
          </div>

          <!-- Credit Card Information -->
          <div  class=" flex flex-col items-center pt-4">
            <div id="creditCardInformation" class="hidden w-full relative">

              <!-- Card Number -->
              <label for="card number">Card number:</label>
              <input type="text" id="cardNumber" name="cardNumber" placeholder="Card number"
                class="mt-1 w-full  px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">
              <!--svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5 text-gray-400 absolute top-9 left-8">
                <path fill-rule="evenodd" d="M2.5 4A1.5 1.5 0 0 0 1 5.5V6h18v-.5A1.5 1.5 0 0 0 17.5 4h-15ZM19 8.5H1v6A1.5 1.5 0 0 0 2.5 16h15a1.5 1.5 0 0 0 1.5-1.5v-6ZM3 13.25a.75.75 0 0 1 .75-.75h1.5a.75.75 0 0 1 0 1.5h-1.5a.75.75 0 0 1-.75-.75Zm4.75-.75a.75.75 0 0 0 0 1.5h3.5a.75.75 0 0 0 0-1.5h-3.5Z" clip-rule="evenodd" />
              </svg-->

              <!-- Expiry Date -->
              <label for="expiry date">Expiry date:</label>
              <input type="date" id="expiryDate" name="expiryDate" placeholder="       Expiry Date"
                class="mt-1 w-full  px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">
              
              <!-- Security code -->
              <label for="security code">Security code:</label> 
              <input type="text" id="securityCode" name="securityCode" placeholder="---"
                 class="mt-1 w-full  px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">
               
              <!-- Country -->
              <label for="country">Country:</label> 
              <input type="text" id="country" name="country" placeholder=""
                 class="mt-1 w-full  px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">
            </div>
          </div>

          <!-- Paypal -->
          <div class="mb-3 flex flex-row items-center">
            <input type="radio" id="paypal" name="paymentMethod" value="Paypal" class="mr-4" onclick="paypalInformation()">
            <label>
              <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" id="paypal">
                <path fill="#139AD6" d="M49.2 28.2h-3.4c-.2 0-.4.2-.5.4l-1.4 8.8c0 .2.1.3.3.3H46c.2 0 .3-.1.3-.3l.4-2.5c0-.2.2-.4.5-.4h1.1c2.3 0 3.6-1.1 3.9-3.3.2-.9 0-1.7-.4-2.2-.6-.5-1.5-.8-2.6-.8m.4 3.3c-.2 1.2-1.1 1.2-2 1.2H47l.4-2.3c0-.1.1-.2.3-.2h.2c.6 0 1.2 0 1.5.4.2.1.2.4.2.9"></path>
                <path fill="#263B80" d="M24.7 28.2h-3.4c-.2 0-.4.2-.5.4l-1.4 8.8c0 .2.1.3.3.3h1.6c.2 0 .4-.2.5-.4l.4-2.4c0-.2.2-.4.5-.4h1.1c2.3 0 3.6-1.1 3.9-3.3.2-.9 0-1.7-.4-2.2-.6-.5-1.4-.8-2.6-.8m.4 3.3c-.2 1.2-1.1 1.2-2 1.2h-.5l.4-2.3c0-.1.1-.2.3-.2h.2c.6 0 1.2 0 1.5.4.1.1.2.4.1.9M35 31.4h-1.6c-.1 0-.3.1-.3.2l-.1.5-.1-.2c-.4-.5-1.1-.7-1.9-.7-1.8 0-3.4 1.4-3.7 3.3-.2 1 .1 1.9.6 2.5.5.6 1.2.8 2.1.8 1.5 0 2.3-.9 2.3-.9l-.1.5c0 .2.1.3.3.3H34c.2 0 .4-.2.5-.4l.9-5.6c-.1-.1-.3-.3-.4-.3m-2.3 3.2c-.2.9-.9 1.6-1.9 1.6-.5 0-.9-.2-1.1-.4-.2-.3-.3-.7-.3-1.2.1-.9.9-1.6 1.8-1.6.5 0 .8.2 1.1.4.3.3.4.8.4 1.2"></path>
                <path fill="#139AD6" d="M59.4 31.4h-1.6c-.1 0-.3.1-.3.2l-.1.5-.1-.2c-.4-.5-1.1-.7-1.9-.7-1.8 0-3.4 1.4-3.7 3.3-.2 1 .1 1.9.6 2.5.5.6 1.2.8 2.1.8 1.5 0 2.3-.9 2.3-.9l-.1.5c0 .2.1.3.3.3h1.5c.2 0 .4-.2.5-.4l.9-5.6c-.1-.1-.2-.3-.4-.3m-2.3 3.2c-.2.9-.9 1.6-1.9 1.6-.5 0-.9-.2-1.1-.4-.2-.3-.3-.7-.3-1.2.1-.9.9-1.6 1.8-1.6.5 0 .8.2 1.1.4.4.3.5.8.4 1.2"></path>
                <path fill="#263B80" d="M43.7 31.4H42c-.2 0-.3.1-.4.2L39.4 35l-1-3.2c-.1-.2-.2-.3-.5-.3h-1.6c-.2 0-.3.2-.3.4l1.8 5.3-1.7 2.4c-.1.2 0 .5.2.5h1.6c.2 0 .3-.1.4-.2l5.5-7.9c.3-.3.1-.6-.1-.6"></path>
                <path fill="#139AD6" d="m61.3 28.5-1.4 9c0 .2.1.3.3.3h1.4c.2 0 .4-.2.5-.4l1.4-8.8c0-.2-.1-.3-.3-.3h-1.6c-.1-.1-.2 0-.3.2"></path><path fill="#263B80" d="M12 25.2c-.7-.8-2-1.2-3.8-1.2h-5c-.3 0-.6.3-.7.6l-2 13.1c0 .3.2.5.4.5H4l.8-4.9v.2c.1-.3.4-.6.7-.6H7c2.9 0 5.1-1.2 5.8-4.5v-.3c-.1 0-.1 0 0 0 .1-1.3-.1-2.1-.8-2.9"></path>
                <path fill="#139AD6" d="M12.7 28.1v.3c-.7 3.4-2.9 4.5-5.8 4.5H5.4c-.3 0-.6.3-.7.6l-1 6.1c0 .2.1.4.4.4h2.6c.3 0 .6-.2.6-.5v-.1l.5-3.1v-.2c0-.3.3-.5.6-.5h.4c2.5 0 4.5-1 5-4 .2-1.2.1-2.3-.5-3-.1-.2-.3-.4-.6-.5"></path>
                <path fill="#232C65" d="M12 27.8c-.1 0-.2-.1-.3-.1-.1 0-.2 0-.3-.1-.4-.1-.8-.1-1.3-.1H6.2c-.1 0-.2 0-.3.1-.2.1-.3.3-.3.5l-.8 5.2v.2c.1-.3.4-.6.7-.6H7c2.9 0 5.1-1.2 5.8-4.5 0-.1 0-.2.1-.3-.2-.1-.3-.2-.5-.2-.3-.1-.3-.1-.4-.1">
                </path></svg>  
            </label>
          </div> 

          <!--Paypal Information--> 
          <div class="flex flex-col items-center">
            <div id="paypalInformation" class="hidden w-full pb-3 relative">

              <!-- Email -->
              <label for="email">Email:</label>
              <input type="email" id="cardNumber" name="cardNumber" placeholder="Email"
               class="mt-1 w-full  px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">
              
               <!-- Country -->
              <label for="country">Country:</label> 
              <input type="text" id="country" name="country" placeholder=""
                class="mt-1 w-full  px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">
            </div>
          </div>
        </form>
      </div>           
      <!--Submit Payment-->
      <button type="submit" class="submit-button p-2 mt-3 w-1/2 text-xl hover:bg-white hover:border hover:border-indigo-500 hover:text-indigo-500" >Submit payment</button>
    </div>
    
    </div>

    <!--Settings-->
    <div id="settings" class="hidden m-20 w-full"> 
      <p class="text-3xl text-color1  text-center">Settings</p>
      <p class="text-2xl text-color1 mt-6 underline">Your account:</p>
      

      <!--Photo-->
      <div class="mt-3 mb-3">
        <!--input type="file" name="image" id="file" -->
        <p class="text-xl text-color1  mb-3">Profile photo</p>
        <div id="photo" class="flex flex-row justify-between relative">    
          <!--form action="f.php" method="post" enctype="multipart/form-data"> 
          <input type="text" name='ID' class="hidden" value = '<!?php echo $row['id']; ?>'-->      
          <label for="file"> 
          <!--div id="img"><img src="{$row['photo']}" ></div-->    
          <svg id="profilePhoto" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="#B62A81" class="w-24 z-10 h-24 cursor-pointer hover:opacity-50">
            <path fill-rule="evenodd" d="M15 8A7 7 0 1 1 1 8a7 7 0 0 1 14 0Zm-5-2a2 2 0 1 1-4 0 2 2 0 0 1 4 0ZM8 9c-1.825 0-3.422.977-4.295 2.437A5.49 5.49 0 0 0 8 13.5a5.49 5.49 0 0 0 4.294-2.063A4.997 4.997 0 0 0 8 9Z" clip-rule="evenodd" />
          </svg>
          <svg id="camera" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="black" class="hidden w-12 h-12 absolute left-6 top-6 z-0">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
          </svg> 
          </label>
          <!--label for="file">upload</label-->     
          <div class="flex flex-row items-center"> 
            <button id="removePhotoButton" type="button" class="h-1/2 py-2 px-3  rounded hover:bg-[#C2C5CD]" onclick="removePhoto()" >Remove photo</button>       
            <button id="changePhotoButton" type="submit" name="updatePhoto" class="h-1/2 py-2 px-3 bg-color0 rounded hover:bg-[#C2C5CD]" onclick="changePhoto()" >Change photo</button>       
          </div>
          <!--/form-->
        </div>
      </div>
      <hr>
      <!--script>
        document.getElementById('changePhotoButton').addEventListener('click', function() {
            document.getElementById('profilePhoto').classList.add('hidden');
            document.getElementById('camera').classList.add('hidden');
            document.getElementById('img').innerHTML = "<!-?php echo "<img src='{$row['photo']}' class='card-img-top"; ?>"
        });

      </script-->

      <!--First name-->

      <div class="mt-3 mb-3">
        <p class="text-xl text-color1  mb-3">First name</p>
        <div id="firstName" class="flex flex-row justify-between">
          <label id="firstNameLabel"><?php echo $row['firstname']; ?></label>
          <button id="firstNameButton" type="button" 
          class="py-2 px-10 bg-color0 rounded hover:bg-[#C2C5CD]" 
          onclick="editFirstName()" >Edit</button>
        </div>
        <div id="newFirstName" class="hidden flex flex-row justify-between">
          <form action='f.php' method='post'  class="w-full flex flex-row justify-between">
          <input type="text" name='ID' class="hidden" value = '<?php echo $row['ID']; ?>'>
          <input id='newFirstNameInput' type='text' name='newfirstname' placeholder='First name' 
          class='w-2/3 pl-2 focus:outline-none'>   
           <div>
            <button id='cancel' type='button' class='py-2 px-5 mb-2 bg-color0 rounded hover:bg-[#C2C5CD]'
             onclick='cancel()' >Cancel</button>
            <!--a href='f.php? id={$row['ID']}'
            class='py-2 px-7 bg-[#061BB0] text-white rounded hover:bg-[#07188F]' -->
            <button id="save" name='save' type='submit' onclick="save()"
            class='py-2 px-7 bg-[#061BB0] text-white rounded hover:bg-[#07188F]' >Save</button><!--/a-->
            </div>
          </form>    
        </div>
      </div>
      <hr>
      <script>
        function cancel(){
    document.getElementById('firstName').classList.remove('hidden');
    document.getElementById('newFirstName').classList.add('hidden');
      };
      document.getElementById('cancel').onclick = cancel;
      document.getElementById('save').onclick = function save(){
    //document.getElementById('lastNameLabel').innerHTML = document.getElementById('newLastNameInput').value;
    cancel();
};</script>

      <!--Last name-->
      <!--div class="mt-3 mb-3">        
        <p class="text-xl text-color1  mb-3">Last name</p>
        <div id="lastName" class="flex flex-row justify-between">
          <label id="lastNameLabel"></label>
          <button id="lastNameButton" type="button" class="py-2 px-10 bg-color0 rounded hover:bg-[#C2C5CD]" 
          onclick="editLastName()" >Edit</button>
        </div>
        <div id="newLastName" class="hidden flex flex-row justify-between">       
          <form action='f.php' method='post'>
          <input type="text" name='id' class="hidden" value = ''>
          <input id="newLastNameInput" type="text" name="newlastname" placeholder="First name" class="w-2/3 pl-2 focus:outline-none">   
          <div>
            <button id="cancel1" type="button" class="py-2 px-5 mb-2 bg-color0 rounded hover:bg-[#C2C5CD]" onclick="cancel1()" >Cancel</button>
            <button id="save1" type="button" class="py-2 px-7 bg-[#061BB0] text-white rounded hover:bg-[#07188F]" onclick="save1()" >Save</button>    
          </div>
        </form>
        </div>
      
      </div-->
      <div class="mt-3 mb-3">
        <p class="text-xl text-color1  mb-3">Last name</p>
        <div id="lastName" class="flex flex-row justify-between">
          <label id="lastNameLabel"><?php echo $row['lastname']; ?></label>
          <button id="lastNameBtn" type="button" 
          class="py-2 px-10 bg-color0 rounded hover:bg-[#C2C5CD]" 
          onclick="editLastName()" >Edit</button>
        </div>
        <div id="newLastName" class="hidden flex flex-row justify-between">
          <form action='f.php' method='post'  class="w-full flex flex-row justify-between">
          <input type="text" name='ID' class="hidden" value = '<?php echo $row['ID']; ?>'>
          <input id='newLastNameInput' type='text' name='newlastname' placeholder='First name' 
          class='w-2/3 pl-2 focus:outline-none'>   
           <div>
            <button id='cancel1' type='button' class='py-2 px-5 mb-2 bg-color0 rounded hover:bg-[#C2C5CD]'
             onclick='cancel()' >Cancel</button>
            <button id="save1" name='save1' type='submit' onclick="save1()"
            class='py-2 px-7 bg-[#061BB0] text-white rounded hover:bg-[#07188F]' >Save</button>
            </div>
          </form>    
        </div>
      </div>
      <hr>
      <script>
    document.getElementById('lastNameBtn').onclick = function editLastName(){
    document.getElementById('lastName').classList.add('hidden');
    document.getElementById('newLastName').classList.remove('hidden');
    };
    function cancel1(){
    document.getElementById('lastName').classList.remove('hidden');
    document.getElementById('newLastName').classList.add('hidden');
   };
  document.getElementById('cancel1').onclick = cancel1;
  document.getElementById('save1').onclick = function save1(){
    //document.getElementById('lastNameLabel').innerHTML = document.getElementById('newLastNameInput').value;
    cancel1();
};
    </script>
      <!--Email address>
      <div class="mt-3 mb-3">
        <p class="text-xl text-color1  mb-3">Phone</p>
        <div id="phone" class="flex flex-row justify-between">
          <label id="phoneLabel"><§--?php echo $row['phone']; ?></label>
          <button id="phoneButton" type="button" class="py-2 px-10 bg-color0 rounded hover:bg-[#C2C5CD]" onclick="editPhone()" >Edit</button>
        </div>
        <div id="newPhone" class="hidden flex flex-row justify-between">
        <form action='f.php' method='post'  class="w-full flex flex-row justify-between">
          <input type="text" name='ID' class="hidden" value = '<§-?php echo $row['ID']; ?>'>
          <input id="newPhoneInput" type="text" name="phone" placeholder="Phone" class="w-2/3 pl-2 focus:outline-none">   
          <div>
            <button id="cancel2" type="button" class="py-2 px-5 mb-2 bg-color0 rounded hover:bg-[#C2C5CD]" onclick="cancel2()" >Cancel</button>
            <button id="save2" name="save2" type="submit" class="py-2 px-7 bg-[#061BB0] text-white rounded hover:bg-[#07188F]" onclick="save2()" >Save</button>    
          </div>
        </form>
        </div>
      </div>
      <hr>
      <script>
      document.getElementById('phoneButton').onclick = function editPhone(){
    document.getElementById('phone').classList.add('hidden');
    document.getElementById('newPhone').classList.remove('hidden');
};
/*Cansel*/
function cancel2(){
    document.getElementById('phone').classList.remove('hidden');
    document.getElementById('newPhone').classList.add('hidden');
   };
document.getElementById('cancel2').onclick = cancel2;
document.getElementById('save2').onclick = function save2(){
    //document.getElementById('lastNameLabel').innerHTML = document.getElementById('newLastNameInput').value;
    cancel2();
};
</script>
     <p class="text-2xl mt-5 text-color1 underline">Login</p>

      <!-Password->
      <div class="mt-3 w-full mb-3 flex flex-row justify-between">
        <div id="password" class="flex flex-row w-full justify-between">
          <div class="flex flex-row">
          <p id="displaypassword" class="text-xl text-color1  mb-3"><!?php echo md5($row1['password']); ?></p>
          <svg id="closeEye" class="w-6 h-6 text-gray-800 dark:text-white hover:cursor-pointer" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.933 13.909A4.357 4.357 0 0 1 3 12c0-1 4-6 9-6m7.6 3.8A5.068 5.068 0 0 1 21 12c0 1-3 6-9 6-.314 0-.62-.014-.918-.04M5 19 19 5m-4 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
          </svg>
          <svg id="openEye" class="hidden w-6 h-6 text-gray-800 dark:text-white hover:cursor-pointer" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-width="2" d="M21 12c0 1.2-4.03 6-9 6s-9-4.8-9-6c0-1.2 4.03-6 9-6s9 4.8 9 6Z"/>
            <path stroke="currentColor" stroke-width="2" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
          </svg>
        </div>
        <script>
          document.getElementById('closeEye').addEventListener('click', function() {
            document.getElementById('closeEye').classList.add('hidden');
            document.getElementById('openEye').classList.remove('hidden');
            document.getElementById('displaypassword').innerHTML = "<!?php echo $row1['password']; ?>"
          });
          document.getElementById('openEye').addEventListener('click', function() {
            document.getElementById('openEye').classList.add('hidden');
            document.getElementById('closeEye').classList.remove('hidden');
            document.getElementById('displaypassword').innerHTML = "<!?php echo md5($row1['password']); ?>"
          });
        </script>
          <button id="passwordButton" type="button" class="py-2 px-10 bg-color0 rounded hover:bg-[#C2C5CD]" onclick="editPassword()" >Edit</button>
        </div>
        <div id="newPassword" class="hidden w-full flex flex-row justify-between">
        <form action='f.php' method='post' class="w-full flex flex-row justify-between">
          <input type="text" name='rowemail' class="hidden" value = '<!?php echo $row['email']; ?>'>
          <input id="newPasswordInput" type="password" name="password" placeholder="Password" class="w-2/3 pl-2 focus:outline-none">   
          <div>
            <button id="cancel3" type="button" class="py-2 mb-2 px-5 bg-color0 rounded hover:bg-[#C2C5CD]" onclick="cancel3()" >Cancel</button>
            <button id="save3" name="save3" type="submit" class="py-2 px-7 bg-[#061BB0] text-white rounded hover:bg-[#07188F]" onclick="save3()" >Save</button>    
          </div>
        </form>
        </div>
        
      </div>
      <script>
        document.getElementById('passwordButton').onclick = function editPassword(){
    document.getElementById('password').classList.add('hidden');
    document.getElementById('newPassword').classList.remove('hidden');
};
/*Cansel*/
function cancel3(){
    document.getElementById('password').classList.remove('hidden');
    document.getElementById('newPassword').classList.add('hidden');
   };
document.getElementById('cancel3').onclick = cancel3;
/*document.getElementById('save3').onclick = function save3(){
    //document.getElementById('lastNameLabel').innerHTML = document.getElementById('newLastNameInput').value;
    cancel3();
};*/
      </script-->

      <!--Phone-->
      <div class="mt-3 mb-3">
        <p class="text-xl text-color1  mb-3">Phone</p>
        <div id="emailAddress" class="flex flex-row justify-between">
          <label id="emailAddressLabel"><?php echo $row['phone']; ?></label>
          <button id="emailAddressButton" type="button" class="py-2 px-10 bg-color0 rounded hover:bg-[#C2C5CD]" onclick="editEmailAddress()" >Edit</button>
        </div>
        <div id="newEmailAddress" class="hidden flex flex-row justify-between">
        <form action='f.php' method='post'  class="w-full flex flex-row justify-between">
          <input type="text" name='ID' class="hidden" value = '<?php echo $row['ID']; ?>'>
          <input id="newEmailAddressInput" type="text" name="phone" placeholder="First name" class="w-2/3 pl-2 focus:outline-none">   
          <div>
            <button id="cancel2" type="button" class="py-2 px-5 mb-2 bg-color0 rounded hover:bg-[#C2C5CD]" onclick="cancel2()" >Cancel</button>
            <button id="save2" name="save2" type="submit" class="py-2 px-7 bg-[#061BB0] text-white rounded hover:bg-[#07188F]" onclick="save2()" >Save</button>    
          </div>
        </form>
        </div>
      </div>
      <hr>
      <script>
      document.getElementById('emailAddressButton').onclick = function editEmailAddress(){
    document.getElementById('emailAddress').classList.add('hidden');
    document.getElementById('newEmailAddress').classList.remove('hidden');
};
/*Cansel*/
function cancel2(){
    document.getElementById('emailAddress').classList.remove('hidden');
    document.getElementById('newEmailAddress').classList.add('hidden');
   };
document.getElementById('cancel2').onclick = cancel2;
document.getElementById('save2').onclick = function save2(){
    //document.getElementById('lastNameLabel').innerHTML = document.getElementById('newLastNameInput').value;
    cancel2();
};
</script>
     <p class="text-2xl mt-5 text-color1 underline">Login</p>

      <!--Password-->
      <div class="mt-3 w-full mb-3 flex flex-row justify-between">
        <div id="password" class="flex flex-row w-full justify-between">
          <div class="flex flex-row">
          <p id="displaypassword" class="text-xl text-color1  mb-3"><?php echo md5($row1['password']); ?></p>
          <svg id="closeEye" class="w-6 h-6 text-gray-800 dark:text-white hover:cursor-pointer" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.933 13.909A4.357 4.357 0 0 1 3 12c0-1 4-6 9-6m7.6 3.8A5.068 5.068 0 0 1 21 12c0 1-3 6-9 6-.314 0-.62-.014-.918-.04M5 19 19 5m-4 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
          </svg>
          <svg id="openEye" class="hidden w-6 h-6 text-gray-800 dark:text-white hover:cursor-pointer" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-width="2" d="M21 12c0 1.2-4.03 6-9 6s-9-4.8-9-6c0-1.2 4.03-6 9-6s9 4.8 9 6Z"/>
            <path stroke="currentColor" stroke-width="2" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
          </svg>
        </div>
        <script>
          document.getElementById('closeEye').addEventListener('click', function() {
            document.getElementById('closeEye').classList.add('hidden');
            document.getElementById('openEye').classList.remove('hidden');
            document.getElementById('displaypassword').innerHTML = "<?php echo $row1['password']; ?>"
          });
          document.getElementById('openEye').addEventListener('click', function() {
            document.getElementById('openEye').classList.add('hidden');
            document.getElementById('closeEye').classList.remove('hidden');
            document.getElementById('displaypassword').innerHTML = "<?php echo md5($row1['password']); ?>"
          });
        </script>
          <button id="passwordButton" type="button" class="py-2 px-10 bg-color0 rounded hover:bg-[#C2C5CD]" onclick="editPassword()" >Edit</button>
        </div>
        <div id="newPassword" class="hidden w-full flex flex-row justify-between">
        <form action='f.php' method='post' class="w-full flex flex-row justify-between">
          <input type="text" name='rowemail' class="hidden" value = '<?php echo $row['email']; ?>'>
          <input id="newPasswordInput" type="password" name="password" placeholder="Password" class="w-2/3 pl-2 focus:outline-none">   
          <div>
            <button id="cancel3" type="button" class="py-2 mb-2 px-5 bg-color0 rounded hover:bg-[#C2C5CD]" onclick="cancel3()" >Cancel</button>
            <button id="save3" name="save3" type="submit" class="py-2 px-7 bg-[#061BB0] text-white rounded hover:bg-[#07188F]" onclick="save3()" >Save</button>    
          </div>
        </form>
        </div>
        
      </div>
      <script>
        document.getElementById('passwordButton').onclick = function editPassword(){
    document.getElementById('password').classList.add('hidden');
    document.getElementById('newPassword').classList.remove('hidden');
};
/*Cansel*/
function cancel3(){
    document.getElementById('password').classList.remove('hidden');
    document.getElementById('newPassword').classList.add('hidden');
   };
document.getElementById('cancel3').onclick = cancel3;
document.getElementById('save3').onclick = function save3(){
    //document.getElementById('lastNameLabel').innerHTML = document.getElementById('newLastNameInput').value;
    cancel3();
};
      </script>



      <!--button href="update.php? id={$row['email']}" name='update' type='submit'>Update a Product </button-->
      <!--?php
      echo "<a href='f.php? id={$row['ID']}' id='saveAll' onclick='saveAll()' style='background-color:green;padding:20px;color:white;text-decoration:none;font-size:20px;'>click here to continue</a>";
       ?--> 
       <!--/form-->

    </div>
    
    <!--Your Projects problem!!!!!!!!!!-->
    <div id="yourProjects" class="hidden m-20 w-full">
      <p class="text-2xl text-color1 text-center pb-10">Your projects</p>
      <div class="row">
        <div class="col-3 bg-light  border p-2 border-info text-center font-weight-bold">Projects</div>
        <div class="col-3 bg-light  border p-2 border-info text-center font-weight-bold">Budget</div>
        <div class="col-3 bg-light  border p-2 border-info text-center font-weight-bold">Team</div>
        <div class="col-3 bg-light  border p-2 border-info text-center font-weight-bold">Status</div>
      </div> 
      <div class="row">
        <div class="col-3 border p-2 border-info text-center"><a href="projectProgress.php" target="_blank">CREATIVE THINKING</a></div>
        <div class="col-3 border p-2 border-info text-center">Budget</div>
        <div class="col-3 border p-2 border-info text-center">Team</div>
        <div class="col-3 border p-2 border-info text-center">In progress</div>
      </div> 
      <?php
        $result = mysqli_query($connexion, "SELECT * FROM project WHERE id_client={$row['ID']}");
        while($row = mysqli_fetch_array($result)){
          echo "<div class='row'>
          <div class='col-3 border p-2 border-info text-center'><a href='projectProgress.php' target='_blank'>{$row['title']}</a></div>
          <div class='col-3 border p-2 border-info text-center'>{$row['budget']}</div>
          <div class='col-3 border p-2 border-info text-center'>Team</div>
          <div class='col-3 border p-2 border-info text-center'>{$row['status']}</div>
        </div> ";
        }
        ?>
    </div>
   
  </div>
 
<!-- Footer -->
<footer id="footer" class="text-center text-[#3963A4] lg:text-left">
  <div class="bg-white border-t-2 border-[#3963A4] flex items-center justify-center  p-1 lg:justify-around">
    <div class="me-12 hidden lg:block">
      <span>Get connected with us on social networks:</span>
    </div>
    <!-- Social network icons container -->
    <div class="flex justify-center">
      <a href="#!" class="me-6 [&>svg]:h-4 [&>svg]:w-4">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          fill="#3963A4"
          viewBox="0 0 320 512">
          <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc. -->
          <path
            d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z" />
        </svg>
      </a>
      <a href="#!" class="me-6 [&>svg]:h-4 [&>svg]:w-4 ">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          fill="#3963A4"
          viewBox="0 0 512 512">
          <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc. -->
          <path
            d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z" />
        </svg>
      </a>
      <a href="#!" class="me-6 [&>svg]:h-4 [&>svg]:w-4">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          fill="#3963A4"
          viewBox="0 0 488 512">
          <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc. -->
          <path
            d="M488 261.8C488 403.3 391.1 504 248 504 110.8 504 0 393.2 0 256S110.8 8 248 8c66.8 0 123 24.5 166.3 64.9l-67.5 64.9C258.5 52.6 94.3 116.6 94.3 256c0 86.5 69.1 156.6 153.7 156.6 98.2 0 135-70.4 140.8-106.9H248v-85.3h236.1c2.3 12.7 3.9 24.9 3.9 41.4z" />
        </svg>
      </a>
      <a href="#!" class="me-6 [&>svg]:h-4 [&>svg]:w-4">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          fill="#3963A4"
          viewBox="0 0 448 512">
          <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc. -->
          <path
            d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z" />
        </svg>
      </a>
      <a href="#!" class="me-6 [&>svg]:h-4 [&>svg]:w-4">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          fill="#3963A4"
          viewBox="0 0 448 512">
          <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc. -->
          <path
            d="M100.3 448H7.4V148.9h92.9zM53.8 108.1C24.1 108.1 0 83.5 0 53.8a53.8 53.8 0 0 1 107.6 0c0 29.7-24.1 54.3-53.8 54.3zM447.9 448h-92.7V302.4c0-34.7-.7-79.2-48.3-79.2-48.3 0-55.7 37.7-55.7 76.7V448h-92.8V148.9h89.1v40.8h1.3c12.4-23.5 42.7-48.3 87.9-48.3 94 0 111.3 61.9 111.3 142.3V448z" />
        </svg>
      </a>
      <a href="#!" class="[&>svg]:h-4 [&>svg]:w-4">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          fill="#3963A4"
          viewBox="0 0 496 512">
          <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc. -->
          <path
            d="M165.9 397.4c0 2-2.3 3.6-5.2 3.6-3.3 .3-5.6-1.3-5.6-3.6 0-2 2.3-3.6 5.2-3.6 3-.3 5.6 1.3 5.6 3.6zm-31.1-4.5c-.7 2 1.3 4.3 4.3 4.9 2.6 1 5.6 0 6.2-2s-1.3-4.3-4.3-5.2c-2.6-.7-5.5 .3-6.2 2.3zm44.2-1.7c-2.9 .7-4.9 2.6-4.6 4.9 .3 2 2.9 3.3 5.9 2.6 2.9-.7 4.9-2.6 4.6-4.6-.3-1.9-3-3.2-5.9-2.9zM244.8 8C106.1 8 0 113.3 0 252c0 110.9 69.8 205.8 169.5 239.2 12.8 2.3 17.3-5.6 17.3-12.1 0-6.2-.3-40.4-.3-61.4 0 0-70 15-84.7-29.8 0 0-11.4-29.1-27.8-36.6 0 0-22.9-15.7 1.6-15.4 0 0 24.9 2 38.6 25.8 21.9 38.6 58.6 27.5 72.9 20.9 2.3-16 8.8-27.1 16-33.7-55.9-6.2-112.3-14.3-112.3-110.5 0-27.5 7.6-41.3 23.6-58.9-2.6-6.5-11.1-33.3 2.6-67.9 20.9-6.5 69 27 69 27 20-5.6 41.5-8.5 62.8-8.5s42.8 2.9 62.8 8.5c0 0 48.1-33.6 69-27 13.7 34.7 5.2 61.4 2.6 67.9 16 17.7 25.8 31.5 25.8 58.9 0 96.5-58.9 104.2-114.8 110.5 9.2 7.9 17 22.9 17 46.4 0 33.7-.3 75.4-.3 83.6 0 6.5 4.6 14.4 17.3 12.1C428.2 457.8 496 362.9 496 252 496 113.3 383.5 8 244.8 8zM97.2 352.9c-1.3 1-1 3.3 .7 5.2 1.6 1.6 3.9 2.3 5.2 1 1.3-1 1-3.3-.7-5.2-1.6-1.6-3.9-2.3-5.2-1zm-10.8-8.1c-.7 1.3 .3 2.9 2.3 3.9 1.6 1 3.6 .7 4.3-.7 .7-1.3-.3-2.9-2.3-3.9-2-.6-3.6-.3-4.3 .7zm32.4 35.6c-1.6 1.3-1 4.3 1.3 6.2 2.3 2.3 5.2 2.6 6.5 1 1.3-1.3 .7-4.3-1.3-6.2-2.2-2.3-5.2-2.6-6.5-1zm-11.4-14.7c-1.6 1-1.6 3.6 0 5.9 1.6 2.3 4.3 3.3 5.6 2.3 1.6-1.3 1.6-3.9 0-6.2-1.4-2.3-4-3.3-5.6-2z" />
        </svg>
      </a>
    </div>
  </div>
  <!--Copyright section-->
  <div class="bg-black/5  text-center text-black">
    <span>© 2024 Copyright:</span>
    <a class="font-semibold" href="https://tw-elements.com/">CREATIVE THINKING</a>
  </div>
</footer>

<script src="../JavaScript/settings.js"></script>
<script src="../JavaScript/payment.js"></script>                                          
<script src="../JavaScript/customerAccount.js"></script>
<script src="../JavaScript/portfolio.js"></script>
<script src="../JavaScript/website.js"></script>
</body>
</html>