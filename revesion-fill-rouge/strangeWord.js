


function strangeWord(word) {
    let newWord = "";
    let words = word.split("",);
   for (let i = 0 ; i < words.length ; i++){
      if(i % 2 == 0){
        newWord+= words[i];
      }
   }
   return newWord;
  }

  console.log( strangeWord('JSCodebox'));
  
  
