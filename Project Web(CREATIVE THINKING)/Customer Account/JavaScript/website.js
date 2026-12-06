/*Add Page*/
document.querySelector('#addPageButton').addEventListener('click', function(){
    document.querySelector('#addPage').innerHTML += `<hr>               <!--title-->
    <div class="mt-3 mb-3">
      <input type="text" placeholder="Title" name="titlePage" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
    </div>
    <!--Description-->
    <div class="mt-3 mb-3">
      <textarea name="content" rows="4" placeholder="Description*" class="p-2 bg-color0 border border-color0 rounded focus:bg-white  focus:outline-none"></textarea><br>  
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
          <input id="dropzone-fil" type="file" class="hidden" />
        </label>
      </div> </div>`;
});