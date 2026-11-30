# PDFDevicePoDoFo
Omnis Library demonstrating additional post production PDF file functionality:

 + Merging PDF files
 + Inserting pages from another PDF file
 + Encrypting PDF files (128 bit AES V2, 256 bit AES V3 and 256 bit AES V3R6 for PDF version 2)
 + Signing PDF files
 + Extracting text from PDF file pages
 + Printing of Acro Forms and reading Data from PDF files
 + Attaching Factor-X and Order-X xml data, as well as generic assets such as PDF, Word, Excel, Powerpoint documents, images and more.

To build the library from the JSON export you will require the PDFDevice external component by Brainy Data (version 6.1 or better) and Studio 11.1 or better. If you do not have it, please request a demo release or if you have a PDFDevice license, download the latest from https://support.brainydata.com.

Please also refer to the online documentation for further information.
https://www.brainydata.com/supportpublic/documentation.htm

## Contents

### src/pdfdevice_podofo_examples_studio_1110

This folder contains the JSON source files for the Omnis library in Github.

To restore these files in Omnis Studio, click 'Project Libraries' in the Studio Browser, then click 'Create project library from JSON'. In the import dialog, navigate to this source folder (containing library.json), then specify a different location for the new Library. Click on Import and open the library in the Studio Browser.

Before importing, ensure you have installed the required external components.

### lib/pdfdevice_podofo_examples

This folder contains the Studio 11.1 pre-build library and demo support files.
