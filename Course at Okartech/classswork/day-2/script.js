
let num1 = 3
let num2 = 7
console.log(num1 + num2)

function sum(a = 3, b = 3) {
    console.log(a)
    return a + b
}

console.log(sum(7, 9))