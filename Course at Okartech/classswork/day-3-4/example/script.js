const taskInput = document.getElementById("taskInput");
const addBtn = document.getElementById("addBtn");
const taskList = document.getElementById("taskList");

const taskText = taskInput.value.trim();

function input_check (value) {
    if (value == "Enter" || value != "") {
        if (taskText != "") {
        	const li = document.createElement("li");
            li.className = "task-item";
            li.innerHTML = taskText;
            taskList.appendChild(li);
            taskInput.style.borderColor = "#ddd";
            taskInput.value = "";
        }
        // else {
        // 	taskInput.style.borderColor = "red";
        //     taskInput.focus();
        //     alert("please enter something !!!!");
        // }
    }
}

window.addEventListener("keydown", (key) => {
    input_check(key.key);
});
addBtn.addEventListener("click", () => {
    input_check(taskText);
});
