function solveTicTacToe(line1, line2, line3) {
    let result = Tie;
    line1 =line1[0].split('');
    line2 =line2[0].split('');
    line3 =line3[0].split('');


    
    for(let i = 0 ; i < 3 ; i++){
        if (line1[i] === line2[i] && line2[i] === line3[i]) {
           
            result = true;
        }
    }
    if(new Set(line1).size === 1 || new Set(line2).size === 1 || new Set(line3).size === 1){
        result = true;
    }
    if((line1[0] === line2[1] && line2[1] === line3[2]) || (line1[2] === line2[1] && line2[1] === line3[0])) {
        result = true;
    }
    
    return result;
  }
  console.log(solveTicTacToe(['OXO'],['XOO'],['XOX']))
//   console.log(['OXO'],['XOO'],['XOX'])