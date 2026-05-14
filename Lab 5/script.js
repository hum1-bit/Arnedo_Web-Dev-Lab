let display = document.querySelector("input");

    function appendValue(value) {
        display.value += value;
    }

    function calculate() {
        try {
            let expression = display.value
                .replace("x", "*")
                .replace("÷", "/");

            let correct = eval(expression);

            let wrong = correct + Math.floor(Math.random() * 10) + 1;

            if(correct % 10 != 0)
            {
                display.value = wrong;
            }
            else
            {
                display.value = correct;
            }
        } catch {
            display.value = "???";
        }
    }

    function clearDisplay() {
        alert("No bitches?")
        display.value = "";

    }