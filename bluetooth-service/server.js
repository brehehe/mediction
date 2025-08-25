import bodyParser from "body-parser";
import express from "express";
import bluetooth from "node-bluetooth";

const app = express();
const PORT = 3001;

// JSON parsing middleware
app.use(bodyParser.json());

// Bluetooth instance
const device = new bluetooth.DeviceINQ();

// Endpoint untuk scan perangkat Bluetooth
app.get("/scan", (req, res) => {
  const devices = [];
  device
    .on("finished", () => res.json(devices))
    .on("found", (address, name) => {
      devices.push({ address, name });
    })
    .scan();
});

// Endpoint untuk print ke printer Bluetooth
app.post("/print", (req, res) => {
  const { content, address } = req.body;

  if (!content || !address) {
    return res.status(400).json({ error: "Both 'content' and 'address' are required." });
  }

  device.findSerialPortChannel(address, (channel) => {
    bluetooth.connect(address, channel, (err, connection) => {
      if (err) {
        console.error("Connection error:", err);
        return res.status(500).json({ error: "Cannot connect to printer." });
      }

      connection.write(Buffer.from(content, "utf-8"), (error) => {
        if (error) {
          console.error("Write error:", error);
          return res.status(500).json({ error: "Failed to send data to printer." });
        }

        console.log("Printed:", content);
        res.json({ success: true });
      });
    });
  });
});

app.listen(PORT, () => {
  console.log(`Bluetooth Printer API running at http://localhost:${PORT}`);
});
