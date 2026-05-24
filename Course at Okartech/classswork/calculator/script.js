let num1 = String();
let num2 = String();
let operator = ["+", "-", "*", "/"];
let number = document.getElementById("input_value");

function cal(num1, operator, num2) {
    switch (operator) {
        case "plus":
           return num1 + num2
        case "minus":
            return num1 - num2
        case "mutiply":
            return num1 * num2
        case "devide":
            return num1 / num2
    }
}

function input(a) {
    if (a === "=") {
        let n1 = parseInt(num1)
        let n2 = parseInt(num2)
        let result;
        if (number.value.includes("+")) {
            result = cal(n1, "plus", n2)
            
        } else if (number.value.includes("-")) {
            
            result = cal(n1, "minus", n2)
            
        }else if (number.value.includes("*")) {
            result = cal(n1, "mutiply", n2)
            
        }else if (number.value.includes("/")) {
            result = cal(n1, "devide",n2)
        }
        number.value =result
        num1 = ""
        num2 = ""

    } else if (a == "c") {
        number.value = "";
        num1 = ""
        num2 = ""
        
    } else {
        number.value += a

        if (number.value.includes("+") || number.value.includes("-") || number.value.includes("*") || number.value.includes("/")) {
            if (operator.includes(a)) {
                return
                
            } else {
                num2 += a
                console.log("this is num2 :" + num2)
            }
            
        } else {
            num1 += a
            console.log("this is num1 :" + num1)
            
        }  
    }
    

}




