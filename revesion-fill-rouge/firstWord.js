let word = "hello world safia";
let mots = [];
let mot = "";
function firstWorld(word) {
    let localMots = [];
    let localMot = "";
   
    for(let i = 0; i < word.length; i++) {
        if(word[i] != " ") {
            console.log(word[i]);
            localMot += word[i];
        }
        else {
            localMots.push(localMot);
            localMot = "";
        }
    }
    if(localMot !== "") {
        localMots.push(localMot);
    }
    return localMots;
}

let wordsArray = firstWorld(word);
let first = wordsArray[0];
let last = wordsArray[wordsArray.length - 1];
console.log(first, last);