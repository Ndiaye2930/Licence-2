const professeurs = [
    {
        nom:"Wane",
        prenom:"Baila",
    }
];
//Recuperer le formualire
const formProf=document.getElementById("form-prof");
//Activer evenement 
formProf.addEventListener("submit", function(event){
    event.preventDefault();
    const NomError = document.getElementById('${nomElem.id}Error');
    const PrenomError = document.getElementById('${nomElem.id}Error');
    if(nomElem.value==''){
        nomElem.classList.add('form-control-is-invalid')
        NomError.classList.add('form-control-invalid-feedback');
        NomError.textContent ="Ce champs est obligatoire"
        return;
    }
    NomError.classList.remove('invalide-feedback');
    NomError.textContent ="Ce champs est obligatoire"
    if(prenomElem.value==''){
        prenomElem.classList.add('form-control-is-invalid')
        PrenomErrorError.classList.add('form-control-invalid-feedback');
        PrenomErrorError.textContent ="Ce champs est obligatoire"
    }
    })
    nomElem.addEventListener('focus', ())
    /**const inputNom=document.querySelector("#nom");
    inputNom.nextElementSibling.textContent="Ce champ est obligatoire"
    
    const inputPrenom=document.querySelector("#prenom");
    addProfesseur({nom:inputNom.value,prenom:inputPrenom.value})
    formProf.reset(); 
})

function addProfesseur(professeur){
    professeurs.push(professeur);
}**/
