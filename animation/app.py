from flask import Flask, render_template, jsonify
import sqlite3

app = Flask(__name__)

def get_db_connection():
    conn = sqlite3.connect("parking.db")
    conn.row_factory = sqlite3.Row
    return conn

@app.route('/')
def dashboard():
    return render_template("index.html")  # your dashboard HTML

@app.route('/stats')
def stats():
    conn = get_db_connection()
    c = conn.cursor()

    # Total slots
    c.execute("SELECT COUNT(*) FROM parking")
    total = c.fetchone()[0]

    # Occupied slots
    c.execute("SELECT COUNT(*) FROM parking WHERE status='occupied'")
    occupied = c.fetchone()[0]

    # Reserved slots
    c.execute("SELECT COUNT(*) FROM parking WHERE status='reserved'")
    reserved = c.fetchone()[0]

    # Free slots
    free = total - (occupied + reserved)

    conn.close()

    # Return data as JSON for frontend
    return jsonify({
        "total": total,
        "occupied": occupied,
        "free": free,
        "reserved": reserved
    })

if __name__ == '__main__':
    app.run(debug=True)
