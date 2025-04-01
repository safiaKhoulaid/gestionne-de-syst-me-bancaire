function firstHello(sentence) {
  if(sentence.search(/^Hello\b/) !== -1){
    return true;
  }
  else {
    return false;
  }
}
console.log("Hello sssdjd".search(/^Hello\b/))