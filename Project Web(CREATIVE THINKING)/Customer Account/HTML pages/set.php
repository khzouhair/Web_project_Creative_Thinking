<div id="website" class="hidden w-full flex flex-col items-center mt-10" >
      <!--form class="our-form" action="website_db.php" method="post">
        <p class="text-3xl text-color1 text-center pb-10">Website</p>
        <input type="text" name='ID' class="hidden" value = '<!?php echo $row['ID']; ?>'>
        <input type="text" name="titleProject"  class="our-input mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"  placeholder="Title*" required="required" aria-required="true" >
        <input type="date" name="start" class="our-input  mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm" required>
        <input type="date" name="end" class="our-input  mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm" required>
        <textarea name="description" id="" rows="4" placeholder="Project description*" class="p-2 border border-color0 rounded bg-color0 focus:outline-none focus:bg-white"></textarea><br>
      </form-->
      <form class="our-form" action="website_db.php" method="post">
        <p class="text-3xl text-color1 text-center pb-10">Website</p>
        <input type="text" name='ID' class="hidden" value = '<?php echo $row['ID']; ?>'>
        <div class="inputs">
          <div class="one-input"><input type="text" name="titleProject"  class="our-input mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"  placeholder="Title*" required="required" aria-required="true" ></div>
          <div class="one-input">Start date*<input type="date" name="start" class="our-input  mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm" required></div>
          <div class="one-input">End date*<input type="date" name="end" class="our-input  mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm" required> </div>
        </div>
        <div class="text-descrip">
          <textarea name="description" id="" rows="4" placeholder="Project description*" class="p-2 border border-color0 rounded bg-color0 focus:outline-none focus:bg-white"></textarea><br>
        </div>
        <!--button type="submit" name="saveProject2" class="submit-button p-2 hover:bg-white hover:border hover:border-indigo-500 hover:text-indigo-500" >Save</button>
      </form-->
        <!--Pages-->   
      <!--form class="our-form" action="website_db.php" method="post"-->   
        <div id="page">
          <div class="ml-2">
          <input type="text" name='ID' class="hidden" value = '<?php echo $row['ID']; ?>'>
            <p class=" text-black font-bold">Pages</p>
            <div class="w-full border border-black rounded">
              <div id="addPage" class="p-2">
                <!--title--->
                <div class="mt-3 mb-3">
                  <input type="text" placeholder="Title" name="titlePage" 
                  class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> 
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
                <button class="border-2 border-gray-300 rounded p-2 w-full hover:bg-color0">+ Add a page</button>    
              </div>
            </div>
          </div>
        </div>
        <button type="submit" name="saveProject" class=" p-2 hover:bg-white hover:border hover:border-indigo-500 hover:text-indigo-500" >Save</button>
      </form>
      
 <!-- #region 


<div id="page">
       <div class="ml-2">
         <p class=" text-black font-bold">Pages</p>
         <div class="w-full border border-black rounded">
           <div id="addPage" class="p-2">
             <!--title-->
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
-->

    <div class="w-full bg-white flex flex-col items-center mb-3">
      <div class="container w-3/5 flex flex-row justify-center p-3 items-center border border-black rounded">
        <form class="w-full">
          <!-- Number of pages -->
          <div class="mb-3">
            <label for="total">Number of pages:</label>
            <input type="number" id="numberPages" name="numberPages" onkeyup="total(this.value)" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">   
            </input>
          </div>

          <!-- Price -->
          <div class="mb-3">
            <label for="price">Price:</label>
            <p id="price" name="price"  class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">
                200DH per page
            </p>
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
        </form>
      </div>           
      <!--Submit Payment-->
      <button type="submit" class="submit-button p-2 hover:bg-white hover:border hover:border-indigo-500 hover:text-indigo-500" >Submit payment</button>

    </div>
    </div>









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
     <button type="submit" name="saveProject" class="submit-button p-2 hover:bg-white hover:border hover:border-indigo-500 hover:text-indigo-500" >Save</button>
     </form>
     <!--Pages-->  
     <form class="our-form" action="website_db.php.php" method="post">
     <div id="page">
          <div class="ml-2">
          <input type="text" name='ID' class="hidden" value = '<?php echo $row['ID']; ?>'>
            <p class=" text-black font-bold">Pages</p>
            <div class="w-full border border-black rounded">
              <div id="addPage" class="p-2">
                <!--title--->
                <div class="mt-3 mb-3">
                  <input type="text" placeholder="Title" name="titlePage" 
                  class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> 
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
                <button class="border-2 border-gray-300 rounded p-2 w-full hover:bg-color0">+ Add a page</button>    
              </div>
            </div>
          </div>
        </div>
     <input type="text" name='ID' class="hidden" value = '<?php echo $row['ID']; ?>'>
     <button type="submit" name="saveProject2" class="submit-button p-2 hover:bg-white hover:border hover:border-indigo-500 hover:text-indigo-500" >Save</button>
    </form> 
   
 <div class="w-full bg-white flex flex-col items-center mb-3">
   <div class="container w-3/5 flex flex-row justify-center p-3 items-center border border-black rounded">
     <form class="w-full">
       <!-- Number of pages -->
       <div class="mb-3">
         <label for="total">Number of pages:</label>
         <input type="number" id="numberPages" name="numberPages" onkeyup="total(this.value)" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">   
         </input>
       </div>

       <!-- Price -->
       <div class="mb-3">
         <label for="price">Price:</label>
         <p id="price" name="price"  class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">
             200DH per page
         </p>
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
     </form>
   </div>           
   <!--Submit Payment-->
   <button type="submit" class="submit-button p-2 hover:bg-white hover:border hover:border-indigo-500 hover:text-indigo-500" >Submit payment</button>

 </div>
 </div>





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
     <!--button type="submit" name="saveProject" class="submit-button p-2 hover:bg-white hover:border hover:border-indigo-500 hover:text-indigo-500" >Save</button>
     </form>
     <!-Pages->  
     <form class="our-form" action="website_db.php.php" method="post"-->
     <div id="page">
          <div class="ml-2">
          <input type="text" name='ID' class="hidden" value = '<?php echo $row['ID']; ?>'>
            <p class=" text-black font-bold">Pages</p>
            <div class="w-full border border-black rounded">
              <div id="addPage" class="p-2">
                <!--title--->
                <div class="mt-3 mb-3">
                  <input type="text" placeholder="Title" name="titlePage" 
                  class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> 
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
                <button class="border-2 border-gray-300 rounded p-2 w-full hover:bg-color0">+ Add a page</button>    
              </div>
            </div>
          </div>
        </div>
     <!--input type="text" name='ID' class="hidden" value = '<!?php echo $row['ID']; ?>'-->
     <button type="submit" name="saveProject" class=" p-2 hover:bg-white hover:border hover:border-indigo-500 hover:text-indigo-500" >Save</button>
    </form> 
   
 <div class="w-full bg-white flex flex-col items-center mb-3">
   <div class="container w-3/5 flex flex-row justify-center p-3 items-center border border-black rounded">
     <form class="w-full">
       <!-- Number of pages -->
       <div class="mb-3">
         <label for="total">Number of pages:</label>
         <input type="number" id="numberPages" name="numberPages" onkeyup="total(this.value)" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">   
         </input>
       </div>

       <!-- Price -->
       <div class="mb-3">
         <label for="price">Price:</label>
         <p id="price" name="price"  class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none  focus:border-indigo-500 sm:text-sm">
             200DH per page
         </p>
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
     </form>
   </div>           
   <!--Submit Payment-->
   <button type="submit" class="submit-button p-2 hover:bg-white hover:border hover:border-indigo-500 hover:text-indigo-500" >Submit payment</button>

 </div>
 </div>