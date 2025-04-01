function cloneObject(object, removeProperties) {
  const arr = Object.entries(object);
  removeProperties = Array.isArray(removeProperties) ? removeProperties : [];
  let obj = {};
  for(let i = 0 ; i < arr.length ; i++){

    if(!removeProperties?.includes(arr[i][0])){
    obj[arr[i][0]] = arr[i][1];}}
    return obj;

  }
 


console.log(cloneObject(
    cloneObject(
        {"name":"Iron Man","age":42,"superPower":"None","friends":0,"overweight":true,"hungry":true},
        ["overweight","hungry"]
      )))


  cloneObject(
    {"apples":7,"bananas":42,"citrones":20,"sausages":2},
    ["sausages"]
  )