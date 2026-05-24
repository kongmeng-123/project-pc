let array1 = [1, 2, 3, 4, 5];
console.log(array1.indexOf(3));
let str = "hello";
console.log(str.indexOf("l"));
console.log(array1.includes(2));
console.log(array1.map((n) => n * 2));
console.log(array1.filter((n) => n > 2));
console.log(array1.reduce((sum, n) => sum + n, 0));


let person = {
    name: "kongmeng",
    gender: "male",
    birthdate: "25/2/2005",
    greet: function show () {
        return "hello " + this.name;
    },
};
console.log("======================");
console.log(person);
console.log(person.greet());
person.email = "kongmeng@gmail.com";
console.log(person);
console.log("======================");
person.name = "myname";
console.log("change name");
console.log(person);
