function camelCase(n) {
  let mots = n.trim().split(/[\s]+|(?=[A-Z])/);
  console.log(mots)
  for(i = 1 ; i < mots.length ; i++){
     mots[i] = mots[i].charAt(0).toUpperCase() + mots[i].slice(1).toLowerCase()
  
  }
  mots[0]= mots[0].toLowerCase()
  mots=mots.join("")
    return mots
}
console.log(camelCase('is not found'));