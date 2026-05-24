const bgMusic = new Audio();
      bgMusic.src =
        "https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3";
      bgMusic.loop = true;
      bgMusic.volume = 0.3;

      const AudioEngine = {
        ctx: null,
        init() {
          this.ctx = new (window.AudioContext || window.webkitAudioContext)();
        },
        playSFX(freq, type, duration) {
          if (!this.ctx) return;
          const osc = this.ctx.createOscillator();
          const gain = this.ctx.createGain();
          osc.type = type;
          osc.frequency.setValueAtTime(freq, this.ctx.currentTime);
          osc.frequency.exponentialRampToValueAtTime(
            0.01,
            this.ctx.currentTime + duration,
          );
          gain.gain.setValueAtTime(0.1, this.ctx.currentTime);
          gain.gain.exponentialRampToValueAtTime(
            0.01,
            this.ctx.currentTime + duration,
          );
          osc.connect(gain);
          gain.connect(this.ctx.destination);
          osc.start();
          osc.stop(this.ctx.currentTime + duration);
        },
      };

      const canvas = document.querySelector("#gameCanvas");
      const c = canvas.getContext("2d");
      canvas.width = 1024;
      canvas.height = 576;
      const gravity = 0.7;

      const playerImg = new Image();
      playerImg.src =
        "data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='150' viewBox='0 0 60 150'%3E%3Crect x='15' y='40' width='30' height='100' fill='%234ade80'/%3E%3Ccircle cx='30' cy='25' r='20' fill='%234ade80'/%3E%3Crect x='45' y='60' width='5' height='60' fill='silver'/%3E%3Crect x='40' y='110' width='15' height='5' fill='%23555'/%3E%3C/svg%3E";

      const enemyImg = new Image();
      enemyImg.src =
        "data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='150' viewBox='0 0 60 150'%3E%3Crect x='15' y='40' width='30' height='100' fill='%23f87171'/%3E%3Ccircle cx='30' cy='25' r='20' fill='%23f87171'/%3E%3Crect x='10' y='60' width='5' height='60' fill='silver'/%3E%3Crect x='5' y='110' width='15' height='5' fill='%23555'/%3E%3C/svg%3E";

      class Sprite {
        constructor({
          position,
          velocity,
          image,
          offset = { x: 0, y: 0 },
          color,
        }) {
          this.position = position;
          this.velocity = velocity;
          this.width = 60;
          this.height = 150;
          this.image = image;
          this.color = color;
          this.lastKey;
          this.attackBox = {
            position: { x: this.position.x, y: this.position.y },
            offset,
            width: 150,
            height: 50,
          };
          this.isAttacking = false;
          this.health = 100;
          this.dead = false;
          this.deathRotation = 0;
        }

        draw() {
          c.save();
          if (this.dead) {
            c.translate(
              this.position.x + this.width / 2,
              this.position.y + this.height,
            );
            c.rotate(this.deathRotation * (Math.PI / 180));
            c.translate(
              -(this.position.x + this.width / 2),
              -(this.position.y + this.height),
            );
          }

          c.drawImage(
            this.image,
            this.position.x,
            this.position.y,
            this.width,
            this.height,
          );

          if (this.isAttacking && !this.dead) {
            c.fillStyle = "rgba(255, 255, 255, 0.7)";
            const swingX =
              this.attackBox.offset.x >= 0
                ? this.position.x + this.width
                : this.position.x - 90;
            c.fillRect(swingX, this.position.y + 40, 90, 10);
          }
          c.restore();
        }

        update() {
          this.draw();
          if (this.dead) {
            if (this.deathRotation < 90) this.deathRotation += 5;
            return;
          }

          this.attackBox.position.x = this.position.x + this.attackBox.offset.x;
          this.attackBox.position.y = this.position.y + 20;

          this.position.x += this.velocity.x;
          this.position.y += this.velocity.y;

          if (
            this.position.y + this.height + this.velocity.y >=
            canvas.height - 90
          ) {
            this.velocity.y = 0;
            this.position.y = canvas.height - 90 - this.height;
          } else {
            this.velocity.y += gravity;
          }

          if (this.position.x < 0) this.position.x = 0;
          if (this.position.x + this.width > canvas.width)
            this.position.x = canvas.width - this.width;
        }

        attack() {
          if (this.dead) return;
          this.isAttacking = true;
          AudioEngine.playSFX(200, "square", 0.05);
          setTimeout(() => {
            this.isAttacking = false;
          }, 150);
        }
      }

      const player = new Sprite({
        position: { x: 150, y: 0 },
        velocity: { x: 0, y: 0 },
        offset: { x: 0, y: 0 },
        image: playerImg,
        color: "#4ade80",
      });

      const enemy = new Sprite({
        position: { x: 800, y: 0 },
        velocity: { x: 0, y: 0 },
        offset: { x: -90, y: 0 },
        image: enemyImg,
        color: "#f87171",
      });

      const keys = {
        a: { pressed: false },
        d: { pressed: false },
        ArrowRight: { pressed: false },
        ArrowLeft: { pressed: false },
      };
      let gameStarted = false;
      let gameOver = false;
      let timer = 60;
      let timerId;

      function rectangularCollision({ rectangle1, rectangle2 }) {
        return (
          rectangle1.attackBox.position.x + rectangle1.attackBox.width >=
            rectangle2.position.x &&
          rectangle1.attackBox.position.x <=
            rectangle2.position.x + rectangle2.width &&
          rectangle1.attackBox.position.y + rectangle1.attackBox.height >=
            rectangle2.position.y &&
          rectangle1.attackBox.position.y <=
            rectangle2.position.y + rectangle2.height
        );
      }

      function determineWinner() {
        if (gameOver) return;
        gameOver = true;
        clearTimeout(timerId);

        const display = document.querySelector("#displayText");
        const span = display.querySelector("span");
        display.style.display = "flex";

        if (player.health === enemy.health) {
          span.innerHTML = "TIE";
        } else if (player.health > enemy.health) {
          span.innerHTML = "PLAYER 1 WINS";
          enemy.dead = true;
          AudioEngine.playSFX(50, "sawtooth", 0.5);
        } else {
          span.innerHTML = "PLAYER 2 WINS";
          player.dead = true;
          AudioEngine.playSFX(50, "sawtooth", 0.5);
        }
        bgMusic.pause();
      }

      function decreaseTimer() {
        if (timer > 0) {
          timerId = setTimeout(decreaseTimer, 1000);
          timer--;
          document.querySelector("#timer").innerHTML = timer;
        } else determineWinner();
      }

      function animate() {
        window.requestAnimationFrame(animate);
        c.fillStyle = "#111";
        c.fillRect(0, 0, canvas.width, canvas.height);
        c.fillStyle = "#333";
        c.fillRect(0, canvas.height - 90, canvas.width, 90);

        player.update();
        enemy.update();

        if (gameOver) {
          player.velocity.x = 0;
          enemy.velocity.x = 0;
          return;
        }

        player.velocity.x = 0;
        enemy.velocity.x = 0;

        if (keys.a.pressed && player.lastKey === "a") {
          player.velocity.x = -5;
          player.attackBox.offset.x = -90;
        } else if (keys.d.pressed && player.lastKey === "d") {
          player.velocity.x = 5;
          player.attackBox.offset.x = 0;
        }

        if (keys.ArrowLeft.pressed && enemy.lastKey === "ArrowLeft") {
          enemy.velocity.x = -5;
          enemy.attackBox.offset.x = -90;
        } else if (keys.ArrowRight.pressed && enemy.lastKey === "ArrowRight") {
          enemy.velocity.x = 5;
          enemy.attackBox.offset.x = 0;
        }

        if (
          rectangularCollision({ rectangle1: player, rectangle2: enemy }) &&
          player.isAttacking
        ) {
          player.isAttacking = false;
          enemy.health -= 20;
          AudioEngine.playSFX(100, "sawtooth", 0.2);
          document.querySelector("#enemyHealth").style.width =
            Math.max(0, enemy.health) + "%";
        }

        if (
          rectangularCollision({ rectangle1: enemy, rectangle2: player }) &&
          enemy.isAttacking
        ) {
          enemy.isAttacking = false;
          player.health -= 20;
          AudioEngine.playSFX(100, "sawtooth", 0.2);
          document.querySelector("#playerHealth").style.width =
            Math.max(0, player.health) + "%";
        }

        if (enemy.health <= 0 || player.health <= 0) determineWinner();
      }

      // UI Navigation logic
      document.querySelector("#start-button").addEventListener("click", () => {
        document.querySelector("#start-overlay").style.display = "none";
        AudioEngine.init();
        bgMusic.play().catch((e) => console.log("Music play blocked", e));
        gameStarted = true;
        decreaseTimer();
        animate();
      });

      document.querySelector("#how-to-btn").addEventListener("click", () => {
        document.querySelector("#start-overlay").style.display = "none";
        document.querySelector("#tutorial-overlay").style.display = "flex";
      });

      document.querySelector("#back-btn").addEventListener("click", () => {
        document.querySelector("#tutorial-overlay").style.display = "none";
        document.querySelector("#start-overlay").style.display = "flex";
      });

      window.addEventListener("keydown", (event) => {
        if (!gameStarted || gameOver) return;
        switch (event.key) {
          case "d":
            keys.d.pressed = true;
            player.lastKey = "d";
            break;
          case "a":
            keys.a.pressed = true;
            player.lastKey = "a";
            break;
          case "w":
            if (player.velocity.y === 0) {
              player.velocity.y = -20;
              AudioEngine.playSFX(400, "triangle", 0.1);
            }
            break;
          case " ":
            player.attack();
            break;
          case "ArrowRight":
            keys.ArrowRight.pressed = true;
            enemy.lastKey = "ArrowRight";
            break;
          case "ArrowLeft":
            keys.ArrowLeft.pressed = true;
            enemy.lastKey = "ArrowLeft";
            break;
          case "ArrowUp":
            if (enemy.velocity.y === 0) {
              enemy.velocity.y = -20;
              AudioEngine.playSFX(400, "triangle", 0.1);
            }
            break;
          case "Enter":
            enemy.attack();
            break;
        }
      });

      window.addEventListener("keyup", (event) => {
        switch (event.key) {
          case "d":
            keys.d.pressed = false;
            break;
          case "a":
            keys.a.pressed = false;
            break;
          case "ArrowRight":
            keys.ArrowRight.pressed = false;
            break;
          case "ArrowLeft":
            keys.ArrowLeft.pressed = false;
            break;
        }
      });