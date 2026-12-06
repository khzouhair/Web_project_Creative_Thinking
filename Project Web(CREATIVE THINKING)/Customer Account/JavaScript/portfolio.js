
/*-----------------------------------Profil------------------------------------------*/
/*Up*/
document.querySelector('#profileButton > svg:nth-child(1)').addEventListener('click', function(){
    document.querySelector('#profile > div:nth-child(2)').classList.add('hidden');
    document.querySelector('#profileButton > svg:nth-child(1)').classList.add('hidden');
    document.querySelector('#profileButton > svg:nth-child(2)').classList.remove('hidden');
    
});

/*Down*/
document.querySelector('#profileButton > svg:nth-child(2)').addEventListener('click',function(){
    document.querySelector('#profile > div:nth-child(2)').classList.remove('hidden');
    document.querySelector('#profileButton > svg:nth-child(2)').classList.add('hidden');
    document.querySelector('#profileButton > svg:nth-child(1)').classList.remove('hidden');
});

/*-----------------------------------Formation------------------------------------------*/
/*Up*/
document.querySelector('#formationButton > svg:nth-child(1)').addEventListener('click', function(){
    document.querySelector('#formation > div:nth-child(2)').classList.add('hidden');
    document.querySelector('#formationButton > svg:nth-child(1)').classList.add('hidden');
    document.querySelector('#formationButton > svg:nth-child(2)').classList.remove('hidden');
});

/*Down*/
document.querySelector('#formationButton > svg:nth-child(2)').addEventListener('click',function(){
    document.querySelector('#formation > div:nth-child(2)').classList.remove('hidden');
    document.querySelector('#formationButton > svg:nth-child(2)').classList.add('hidden');
    document.querySelector('#formationButton > svg:nth-child(1)').classList.remove('hidden');
});

/*Add Formation*/
document.querySelector('#addFormationButton').addEventListener('click', function(){
    document.querySelector('#addFormation').innerHTML += ` <hr>
    <div class="p-5 mb-3">
       <!--Formation-->
    <div class="mt-3 mb-3">
      <p class="text-xl text-color1">Formation</p>
        <div class="flex flex-row justify-between">
        <input type="text" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
        </div>
    </div>
     <!--Institution-->
     <div class="mt-3 mb-3">
      <p class="text-xl text-color1">Institution</p>
        <div class="flex flex-row justify-between">
        <input type="text" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
        </div>
    </div>
     <!--city-->
     <div class="mt-3 mb-3">
      <p class="text-xl text-color1">City</p>
        <div class="flex flex-row justify-between">
        <input type="text" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
        </div>
    </div>
    <!--Start date-->
    <div class="mt-3 mb-3">
      <p class="text-xl text-color1">Start date</p>
        <div class="flex flex-row justify-between">
        <input type="month" class="w-full mt-1 bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
      </div>
    </div>
    <!--End date-->
    <div class="mt-3 mb-3">
      <p class="text-xl text-color1">End date</p>
        <div class="flex flex-row justify-between">
        <input type="month" class="w-full mt-1 bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
      </div>
    </div>
    <!--Description-->
    <div class="mt-3 mb-1">
      <p class="text-xl text-color1">Description</p>
      <textarea id="my-textarea" name="my-textarea" rows="5" class="w-full mt-1 bg-color0 border rounded p-3 focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm placeholder-gray-500" placeholder="A brief description of yourself, your skills, and your professional goals."></textarea>
    </div>
    </div>
`;
});

/*-----------------------------------Professional Experience------------------------------------------*/
/*Up*/
document.querySelector('#professionalExperienceButton > svg:nth-child(1)').addEventListener('click', function(){
    document.querySelector('#professionalExperience > div:nth-child(2)').classList.add('hidden');
    document.querySelector('#professionalExperienceButton > svg:nth-child(1)').classList.add('hidden');
    document.querySelector('#professionalExperienceButton > svg:nth-child(2)').classList.remove('hidden');
});

/*Down*/
document.querySelector('#professionalExperienceButton > svg:nth-child(2)').addEventListener('click',function(){
    document.querySelector('#professionalExperience > div:nth-child(2)').classList.remove('hidden');
    document.querySelector('#professionalExperienceButton > svg:nth-child(2)').classList.add('hidden');
    document.querySelector('#professionalExperienceButton > svg:nth-child(1)').classList.remove('hidden');
});

/*Add Job*/
document.querySelector('#addJobButton').addEventListener('click', function(){
    document.querySelector('#addJob').innerHTML += `<hr>             <div class="p-5 mb-3">
    <!--Job-->
 <div class="mt-3 mb-3">
   <p class="text-xl text-color1">Job</p>
     <div class="flex flex-row justify-between">
     <input type="text" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
     </div>
 </div>
  <!--Employer-->
  <div class="mt-3 mb-3">
   <p class="text-xl text-color1">Employer</p>
     <div class="flex flex-row justify-between">
     <input type="text" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
     </div>
 </div>
  <!--city-->
  <div class="mt-3 mb-3">
   <p class="text-xl text-color1">City</p>
     <div class="flex flex-row justify-between">
     <input type="text" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
     </div>
 </div>
 <!--Start date-->
 <div class="mt-3 mb-3">
   <p class="text-xl text-color1">Start date</p>
     <div class="flex flex-row justify-between">
     <input type="month" class="w-full mt-1 bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
   </div>
 </div>
 <!--End date-->
 <div class="mt-3 mb-3">
   <p class="text-xl text-color1">End date</p>
     <div class="flex flex-row justify-between">
     <input type="month" class="w-full mt-1 bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
   </div>
 </div>
 <!--Description-->
 <div class="mt-3 mb-1">
   <p class="text-xl text-color1">Description</p>
   <textarea id="my-textarea" name="my-textarea" rows="5" class="w-full mt-1 bg-color0 border rounded p-3 focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm placeholder-gray-500" placeholder="A brief description of yourself, your skills, and your professional goals."></textarea>
 </div>
 </div>
`;
});
/*-----------------------------------Skills------------------------------------------*/
/*Up*/
document.querySelector('#skillButton > svg:nth-child(1)').addEventListener('click', function(){
    document.querySelector('#skill > div:nth-child(2)').classList.add('hidden');
    document.querySelector('#skillButton > svg:nth-child(1)').classList.add('hidden');
    document.querySelector('#skillButton > svg:nth-child(2)').classList.remove('hidden');
});

/*Down*/
document.querySelector('#skillButton > svg:nth-child(2)').addEventListener('click',function(){
    document.querySelector('#skill > div:nth-child(2)').classList.remove('hidden');
    document.querySelector('#skillButton > svg:nth-child(2)').classList.add('hidden');
    document.querySelector('#skillButton > svg:nth-child(1)').classList.remove('hidden');
});

/*Add Skill*/
document.querySelector('#addSkillButton').addEventListener('click', function(){
    document.querySelector('#addSkill').innerHTML += `<hr> <p class="text-xl text-color1 mt-3">Skill</p>
    <input type="text" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
    <p class="text-xl text-color1 mt-3">Level</p>
    <input type="range" name="" id="">
`;
});

/*-----------------------------------Language------------------------------------------*/
/*Up*/
document.querySelector('#languageButton > svg:nth-child(1)').addEventListener('click', function(){
    document.querySelector('#language > div:nth-child(2)').classList.add('hidden');
    document.querySelector('#languageButton > svg:nth-child(1)').classList.add('hidden');
    document.querySelector('#languageButton > svg:nth-child(2)').classList.remove('hidden');
});

/*Down*/
document.querySelector('#languageButton > svg:nth-child(2)').addEventListener('click',function(){
    document.querySelector('#language > div:nth-child(2)').classList.remove('hidden');
    document.querySelector('#languageButton > svg:nth-child(2)').classList.add('hidden');
    document.querySelector('#languageButton > svg:nth-child(1)').classList.remove('hidden');
});

/*Add Language*/
document.querySelector('#addLanguageButton').addEventListener('click', function(){
    document.querySelector('#addLanguage').innerHTML += `<hr> <p class="text-xl text-color1 mt-3">Language</p>
    <input type="text" class="mt-1 w-full bg-color0 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:bg-white focus:border-indigo-500 sm:text-sm"> </input> 
    <p class="text-xl text-color1 mt-3">Level</p>
    <input type="range" name="" id="">
`;
});