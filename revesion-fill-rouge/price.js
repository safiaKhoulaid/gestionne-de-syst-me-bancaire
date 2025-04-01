function getPrice(item) {
    let result ="" ;
    let n = item.indexOf('$');
     
    for(let i = n ; i < item.length -1; i++){
      result += item[i]
      console.log(result)
    }
    return result
    
  }
  getPrice('Potatoe salad ($6.50)')