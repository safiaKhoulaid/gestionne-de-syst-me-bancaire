// let panier = [2,2,2,1,1];
// let number = panier.length;
// let uniqueCount = new Set(panier).size;
// let price;

// if(uniqueCount == number && number != 1){
//  let discount= number *8* 0.05 * number;
//  price = number*8 - discount;
// }
// else if(uniqueCount != number && uniqueCount != 1){
//   discount =(Math.pow(uniqueCount,2) * 8 * 0.05 );
//   price = (number * 8) - discount;
  
// }
// else{
//     price = number * 8;
// }

// console.log(price)

// let panier = [2,2,2,1,1];
// let number = panier.length;
// let uniqueCount = new Set(panier).size;
// let price;

// if(uniqueCount == number && number != 1){
//  let discount= number * 8* 0.05 * number;
//  price = number*8 - discount;
// }
// else if(uniqueCount != number && uniqueCount != 1){
//   discount =(Math.pow(uniqueCount,2) * 8 * 0.05 );
//   price = (number * 8) - discount;
  
// }
// else{
//     price = number * 8;
// }

// console.log(price)


let word ="hello safia                 khoulaid     ";

let mots = [];

let mot = "";

for (let i = 0 ; i < word.length ; i++){
  if(word[i] != " "){
    mot+=word[i];
  }
  else{
    if (mot != ""){
      mots.push(mot);
      mot='';
    }
  }
}

let first = mots[0];
let last = mots[mots.length - 1];

console.log("first word",first);
console.log("last name" ,last);
