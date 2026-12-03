const screen = document.querySelector('.screen');
const buttons = document.querySelector('.buttons');
const priority = { '+': 1, '-': 1, '*': 2, '/': 2, 'u-': 3, 'u+': 3 };

function toPostfix(expression) {
    const tokens = expression.match(/\d+\.?\d*|\.\d+|[()+*/-]/g);
    const output = [];
    const stack = [];
    let needNumber = true;

    for (const token of tokens) {
        if (!isNaN(Number(token))) {
            output.push(token);
            needNumber = false;
        } else if (token === '(') {
            stack.push(token);
            needNumber = true;
        } else if (token === ')') {
            while (stack.length > 0 && stack[stack.length - 1] !== '(') {
                output.push(stack.pop());
            }
            stack.pop();
            needNumber = false;
        } else {
            if (needNumber && (token === '-' || token === '+')) {
                stack.push('u' + token);
                continue;
            }
            while (stack.length > 0 &&
                   priority[stack[stack.length - 1]] >= priority[token]) {
                output.push(stack.pop());
            }
            stack.push(token);
            needNumber = true;
        }
    }
    while (stack.length > 0) {
        output.push(stack.pop());
    }
    return output.join(' ');
}

function evaluate(expression) {
    const stack = [];
    const tokens = expression.split(' ');

    for (const token of tokens) {
        if (token === 'u-' || token === 'u+') {
            const a = stack.pop();
            stack.push(token === 'u-' ? -a : a);
        } else if (!isNaN(Number(token))) {
            stack.push(Number(token));
        } else {
            const b = stack.pop();
            const a = stack.pop();

            if (token === '+') stack.push(a + b);
            if (token === '-') stack.push(a - b);
            if (token === '*') stack.push(a * b);
            if (token === '/') stack.push(a / b);
        }
    }
    return stack.pop();
}

function clickHandler(event) {
    const button = event.target;

    if (button.classList.contains('digit') ||
    button.classList.contains('bracket')) {

    if (screen.textContent === '0' && button.textContent !== '.') {
        screen.textContent = button.textContent;
    } else {
        screen.textContent += button.textContent;
    }
}

    else if (button.classList.contains('operation')) {
        const last = screen.textContent.slice(-1);

        if (['+', '-', '*', '/'].includes(last)) {
            screen.textContent = screen.textContent.slice(0, -1);
        }

        screen.textContent += button.textContent;

    } else if (button.classList.contains('clear')) {
        screen.textContent = '0';

    } else if (button.classList.contains('result')) {
        const postfix = toPostfix(screen.textContent);
        screen.textContent = evaluate(postfix).toFixed(2);
    }
}

buttons.addEventListener('click', clickHandler);
