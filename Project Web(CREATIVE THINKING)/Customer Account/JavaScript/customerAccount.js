
/*Profile Icon*/
document.getElementById('profileIcon').addEventListener('click', function() {
    var menu = document.getElementById('menu');
    menu.classList.toggle('hidden');
    //document.querySelector("#content div").classList.toggle("w-1/4")
  });

document.getElementById('dropDownMenuLink').addEventListener('click', function() {
    var menu = document.getElementById('dropDownMenu');
    menu.classList.toggle('hidden');
});

/*Settings Link*/
document.getElementById('settingsLink').addEventListener('click',function(){
    document.getElementById('settings').classList.remove('hidden');
    document.getElementById('chooseProject').classList.add('hidden');
    document.getElementById('website').classList.add('hidden');
    document.getElementById('portfolio').classList.add('hidden');
    document.querySelector('body').classList.remove('h-screen');
});  
/*Settings Icon*/
document.getElementById('settingsIcon').addEventListener('click',function(){
    document.getElementById('settings').classList.remove('hidden');
    document.getElementById('chooseProject').classList.add('hidden');
    document.getElementById('website').classList.add('hidden');
    document.querySelector('body').classList.remove('h-screen');
    document.getElementById('yourProjects').classList.add('hidden');
    document.getElementById('portfolio').classList.add('hidden');
});  
/*Profile Link*/
document.getElementById('profileLink').addEventListener('click',function(){
    document.getElementById('settings').classList.remove('hidden');
    document.getElementById('chooseProject').classList.add('hidden');
    document.getElementById('website').classList.add('hidden');
    document.querySelector('body').classList.remove('h-screen');
    document.getElementById('portfolio').classList.add('hidden');
    document.getElementById('yourProjects').classList.add('hidden');
    /* Sélectionner le div parent avec l'ID 'content'
var parentDiv = document.getElementById('content1');

// Sélectionner tous les div enfants de l'élément parent
var divs = parentDiv.querySelectorAll('div');

// Parcourir chaque div enfant
divs.forEach(function(div) {
    // Vérifier si le div n'a pas la classe 'app'
    if (!div.classList.contains('settings')) {
        // Masquer le div en le rendant invisible
        div.style.display = 'none';
    }*/
});

/*Settings Icon
document.getElementById('settingsIcon').addEventListener('click', function() {
    document.getElementById('settings').classList.remove('hidden');   
    document.getElementById('website').classList.add('hidden');
    document.getElementById('portfolio').classList.add('hidden');
    document.getElementById('chooseProject').classList.add('hidden');
    document.querySelector('body').classList.remove('h-screen');
  });*/

/*Choose Project*/
document.querySelector('#chooseProjectLink').addEventListener('click', function(){
    document.getElementById('chooseProject').classList.remove('hidden');
    document.getElementById('yourProjects').classList.add('hidden');
    document.getElementById('website').classList.add('hidden');
    document.getElementById('settings').classList.add('hidden');
    document.getElementById('portfolio').classList.add('hidden');
    document.querySelector('body').classList.add('h-screen');
});

/*Your Projects!!!!!!!!!!*/
document.querySelector('#yourProjectsLink').addEventListener('click', function(){
   // document.querySelector('body').classList.remove('h-screen');
    document.getElementById('yourProjects').classList.remove('hidden');
    document.getElementById('chooseProject').classList.add('hidden');
    document.getElementById('website').classList.add('hidden');
    document.getElementById('settings').classList.add('hidden');
    document.getElementById('portfolio').classList.add('hidden');
});

/* Website */
document.querySelector("#chooseProject div div:nth-child(1) a ").onclick=function websiteLink(){
    document.getElementById('chooseProject').classList.add('hidden');
    document.getElementById('website').classList.remove('hidden');
    document.querySelector('body').classList.remove('h-screen');
}

/*Portfolio*/
document.querySelector("#chooseProject div div:nth-child(2) a ").onclick=function websiteLink(){
    document.getElementById('chooseProject').classList.add('hidden');
    document.getElementById('portfolio').classList.remove('hidden');
    document.querySelector('body').classList.remove('h-screen');
}

/*Application*/