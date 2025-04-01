function palindrome(pali) {
    let reverse = '';
    for(let i =  pali.length-1 ; i >=0  ; i--){
      reverse += pali[i];
      
    }
    if(pali === reverse){
      return true
    }
    else{
      return false ;
    }
    
  }
 console.log( palindrome('racecar'))