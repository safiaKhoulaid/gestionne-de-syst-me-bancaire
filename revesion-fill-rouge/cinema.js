function cinemaQueue(max, visitors) {
    let count = 0 ; 
    for(let i = 0 ; i < visitors.length ; i ++){
      if (visitors[i]== 'X'){
      count ++;}
    }
  
    if( count == max){
      return "full";
    }
    else if( count < max)
    {
      return "not full :" + (max-count) ;
    }
    else{
        
      return "too much : " + Math.abs(max-count);
    }
    
  }

  console.log(cinemaQueue(6, ['X','O','X','O','O','X','X','X','O','X']) )